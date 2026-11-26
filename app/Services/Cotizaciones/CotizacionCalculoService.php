<?php

namespace App\Services\Cotizaciones;

use App\Models\Cotizaciones\Cotizacion;
use App\Models\Cotizaciones\CotizacionProducto;
use App\Models\Cotizaciones\Producto;
use Exception;

/**
 * Concentra las reglas de cálculo de negocio de cotizaciones.
 *
 * Separa del modelo Eloquent el dimensionamiento (paneles/inversores),
 * los indicadores clave, las series para gráficas y la corrida financiera,
 * para facilitar pruebas unitarias y reutilización desde Services/Controllers.
 */
class CotizacionCalculoService
{
    /**
     * Inyecta el servicio de factores de producción solar.
     *
     * @param FactorProduccionSolarService $factorService Lectura de horas sol, eficiencia, etc.
     */
    public function __construct(
        protected FactorProduccionSolarService $factorService
    ) {}

    /**
     * Calcula la cantidad de paneles necesarios según consumo y capacidad.
     *
     * Convierte el consumo anual a Wh y aplica horas de sol y eficiencia
     * obtenidas de FactorProduccionSolarService; redondea hacia arriba.
     *
     * @param float $consumoAnualKwh Consumo anual total en kWh.
     * @param float $capacidadPanelW Capacidad del panel en watts.
     * @return int Cantidad de paneles requerida (ceil).
     */
    public function calcularPaneles(float $consumoAnualKwh, float $capacidadPanelW): int
    {
        $numerador = $consumoAnualKwh * 1000;
        $horasSol = $this->factorService->obtenerHorasSol() ?? 5;
        $eficiencia = $this->factorService->obtenerEficiencia() ?? 0.95;

        $denominador = (365 * $horasSol * $capacidadPanelW) * $eficiencia;

        return (int) ceil($numerador / $denominador);
    }

    /**
     * Calcula cuántos inversores se necesitan para una cantidad de paneles.
     *
     * Usa el sobredimensionamiento configurado para estimar paneles por inversor
     * y redondea hacia arriba la cantidad de inversores.
     *
     * @param int $cantidadPaneles Número de paneles del sistema.
     * @param float $capacidadInversorKw Capacidad del inversor en kW.
     * @param float $capacidadPanelW Capacidad de cada panel en watts.
     * @return int Cantidad de inversores requerida (ceil).
     */
    public function calcularInversores(int $cantidadPaneles, float $capacidadInversorKw, float $capacidadPanelW): int
    {
        $sobredim = $this->factorService->obtenerSobredimensionamiento() ?? 1.25;
        $panelesPorInversor = floor((($capacidadInversorKw * 1000) * $sobredim) / $capacidadPanelW);

        return (int) ceil($cantidadPaneles / $panelesPorInversor);
    }

    /**
     * Recalcula y persiste cantidades de paneles e inversores de una cotización.
     *
     * Obtiene el panel cotizado y el consumo anual; calcula paneles. Si no hay
     * inversor (o se fuerza automático), selecciona uno y lo crea; si ya existe,
     * solo actualiza cantidades. Actualiza también la cantidad de paneles.
     *
     * @param int $cotizacionId ID de la cotización a recalcular.
     * @param bool $calcularAutomatico Si true, elimina el inversor actual y elige uno automático.
     * @return array{panel_cotizacion_id: int, cantidad_paneles: int, inversor_cotizacion_id: int, cantidad_inversores: int}
     *
     * @throws Exception Si no hay panel seleccionado o no hay inversor compatible.
     */
    public function calcularPanelesInversores(int $cotizacionId, bool $calcularAutomatico = false): array
    {
        $cotizacion = Cotizacion::with(['productos.productos.categoria'])->findOrFail($cotizacionId);

        $panel = $cotizacion->productos->first(
            fn($item) => $item->productos &&
                $item->productos->categoria->tipo_producto_id == 1
        );

        if (!$panel) {
            throw new Exception('No hay panel seleccionado');
        }

        $consumo = is_string($cotizacion->consumo)
            ? json_decode($cotizacion->consumo, true)
            : $cotizacion->consumo;
        $consumoAnual = array_sum($consumo);

        $cantidadPaneles = $this->calcularPaneles($consumoAnual, $panel->productos->capacidad);

        $inversorExistente = $cotizacion->productos->first(
            fn($item) => $item->productos &&
                $item->productos->categoria->tipo_producto_id == 2
        );

        if ($calcularAutomatico === true && $inversorExistente) {
            $inversorExistente->delete();
            $inversorExistente = null;
        }

        if (!$inversorExistente) {
            $productoInversor = $this->seleccionarInversorAutomatico(
                $cantidadPaneles,
                $panel->productos->capacidad
            );
            $cantidadInversores = $this->calcularInversores(
                $cantidadPaneles,
                $productoInversor->capacidad,
                $panel->productos->capacidad
            );
            $inversorCotizado = CotizacionProducto::create([
                'cotizacion_id' => $cotizacion->id,
                'producto_id' => $productoInversor->id,
                'cantidad' => $cantidadInversores,
                'precio_unitario' => $productoInversor->calcularPrecio()
            ]);
        } else {
            $cantidadInversores = $this->calcularInversores(
                $cantidadPaneles,
                $inversorExistente->productos->capacidad,
                $panel->productos->capacidad
            );
            $inversorExistente->update(['cantidad' => $cantidadInversores]);
            $inversorCotizado = $inversorExistente;
        }

        $panel->update(['cantidad' => $cantidadPaneles]);

        return [
            'panel_cotizacion_id' => $panel->id,
            'cantidad_paneles' => $cantidadPaneles,
            'inversor_cotizacion_id' => $inversorCotizado->id,
            'cantidad_inversores' => $cantidadInversores,
        ];
    }

    /**
     * Selecciona el inversor más pequeño que soporte la potencia del sistema.
     *
     * Calcula la potencia total en kW de los paneles y busca el primer inversor
     * (ordenado por capacidad) cuya capacidad con sobredimensionamiento la cubra.
     *
     * @param int $cantidadPaneles Número de paneles del sistema.
     * @param float $potenciaPanelW Capacidad de cada panel en watts.
     * @return Producto Inversor seleccionado del catálogo.
     *
     * @throws Exception Si ningún inversor soporta la potencia requerida.
     */
    public function seleccionarInversorAutomatico(int $cantidadPaneles, float $potenciaPanelW): Producto
    {
        $potenciaTotalKW = ($cantidadPaneles * $potenciaPanelW) / 1000;
        $inversores = Producto::whereRelation('categoria', 'tipo_producto_id', 2)
            ->orderBy('capacidad')
            ->get();

        $sobredim = $this->factorService->obtenerSobredimensionamiento() ?? 1.25;

        foreach ($inversores as $inversor) {
            $capacidadReal = $inversor->capacidad * $sobredim;
            if ($capacidadReal >= $potenciaTotalKW) {
                return $inversor;
            }
        }

        throw new Exception('No existe un inversor que soporte la potencia requerida');
    }

    /**
     * Calcula los indicadores clave de la cotización (producción, ROI, cobertura).
     *
     * Carga cotización, tarifa y panel; deriva producción/consumo, inversión,
     * ahorro, retorno, rentabilidad y pago CFE post-instalación.
     *
     * @param int $cotizacionId ID de la cotización a evaluar.
     * @return array<string, mixed>|false Arreglo de indicadores, o false si faltan datos.
     */
    public function calcularDatosClave(int $cotizacionId): array|false
    {
        $cotizacion = Cotizacion::with(['tarifa', 'productos.productos.categoria'])->find($cotizacionId);
        if (!$cotizacion) {
            return false;
        }

        $tarifa = $cotizacion->tarifa;
        if (!$tarifa) {
            return false;
        }

        $panel = $cotizacion->productos
            ->first(function ($item) {
                return $item->productos && $item->productos->categoria->tipo_producto_id == 1;
            });
        if (!$panel) {
            return false;
        }

        $numPaneles = (float) $panel->cantidad;
        $panelPotencia = (float) $panel->productos->capacidad;
        $horasSol = $this->factorService->obtenerHorasSol() ?? 5;

        $produccionAnualAproximada = ($numPaneles * $panelPotencia * $horasSol) / 1000 * 60 * 6;

        $consumoArray = $cotizacion->consumo;
        if (is_string($consumoArray)) {
            $consumoArray = json_decode($consumoArray, true);
        }
        $consumoAnual = array_sum($consumoArray);

        $promedioConsumoMensual = $consumoAnual / 12;
        $promedioProduccionMensual = $produccionAnualAproximada / 12;

        $subtotal = $cotizacion->productos->sum(function ($item) {
            return $item->cantidad * $item->precio_unitario;
        });
        $inversionTotal = $subtotal * 1.16;

        $precioKwh = (float) $tarifa->costo;
        $pagoCFEAnual = $tarifa->pago_anual;
        $ahorroAnual = ($consumoAnual * $precioKwh) - $pagoCFEAnual;
        if ($ahorroAnual < 1) {
            $ahorroAnual = 1;
        }

        $retornoInversion = $inversionTotal / $ahorroAnual;
        $coberturaPorcentaje = $produccionAnualAproximada / $consumoAnual * 100;

        $tipoRecibo = $cotizacion->recibo_id == 1 ? 'Mensual' : 'Bimestral';
        if ($tipoRecibo == "Mensual") {
            $pagoMinimoCFE = $tarifa->pago_bimestral / 2;
        } else {
            $pagoMinimoCFE = $tarifa->pago_bimestral;
        }

        $pagoCFE = ($promedioConsumoMensual - $promedioProduccionMensual) * $precioKwh;
        if ($pagoCFE < $pagoMinimoCFE) {
            $pagoCFE = $pagoMinimoCFE;
        }

        $paybackAnios = $inversionTotal / $ahorroAnual;
        $rentabilidadAnual = $ahorroAnual / $inversionTotal;
        $rentabilidadPorcentaje = $rentabilidadAnual * 100;

        return [
            'num_paneles' => $numPaneles,
            'panel_potencia_w' => $panelPotencia,
            'produccion_anual_aproximada' => $produccionAnualAproximada,
            'promedio_produccion_mensual' => $promedioProduccionMensual,
            'consumo_anual' => $consumoAnual,
            'promedio_consumo_mensual' => $promedioConsumoMensual,
            'subtotal' => $subtotal,
            'inversion_total' => $inversionTotal,
            'precio_kwh' => $precioKwh,
            'pago_cfe_anual' => $pagoCFEAnual,
            'ahorro_anual' => $ahorroAnual,
            'retorno_inversion_anos' => round($paybackAnios, 2),
            'rentabilidad_anual' => round($rentabilidadAnual, 4),
            'rentabilidad_porcentaje' => round($rentabilidadPorcentaje, 2),
            'retorno_inversion_anos' => $retornoInversion,
            'cobertura_porcentaje' => $coberturaPorcentaje,
            'pago_cfe_post_paneles' => $pagoCFE,
            'pago_minimo_cfe' => $pagoMinimoCFE,
            'tipo_recibo' => $tipoRecibo,
        ];
    }

    /**
     * Genera las series de consumo y producción para gráficas del PDF.
     *
     * Normaliza el consumo a mensual/bimestral según la longitud del arreglo
     * y calcula producción con horas de sol mensuales y cantidad de paneles.
     *
     * @param Cotizacion $cotizacion Cotización con productos y consumo.
     * @return array<string, mixed>|null Series y categorías, o null si no hay panel.
     */
    public function calcularGraficas(Cotizacion $cotizacion): ?array
    {
        $cotizacion->load(['productos.productos.categoria', 'tarifa']);

        $panel = $cotizacion->productos->first(function ($item) {
            return $item->productos && $item->productos->categoria->tipo_producto_id == 1;
        });
        if (!$panel) {
            return null;
        }

        $cantidadPaneles = (float) $panel->cantidad;
        $capacidadPanelW = (float) $panel->productos->capacidad;

        $consumo = $cotizacion->consumo;
        if (is_string($consumo)) {
            $consumo = json_decode($consumo, true);
        }
        $consumoAnual = array_sum($consumo);

        if (count($consumo) == 12) {
            $consumoMensualArray = array_map(fn($v) => (float) $v, $consumo);
            $consumoBimestralArray = [];
            for ($i = 0; $i < 12; $i += 2) {
                $consumoBimestralArray[] = $consumoMensualArray[$i] + $consumoMensualArray[$i + 1];
            }
        } elseif (count($consumo) == 6) {
            $consumoBimestralArray = array_map(fn($v) => (float) $v, $consumo);
            $consumoMensualArray = [];
            foreach ($consumoBimestralArray as $bimestre) {
                $mensual = $bimestre / 2;
                $consumoMensualArray[] = $mensual;
                $consumoMensualArray[] = $mensual;
            }
        } else {
            $consumoMensualArray = [];
            $consumoMensualReal = round($consumoAnual / 12, 2);
            for ($i = 0; $i < 12; $i++) {
                $consumoMensualArray[] = $consumoMensualReal;
            }
            $consumoBimestralArray = [];
            $consumoBimestralReal = round($consumoAnual / 6, 2);
            for ($i = 0; $i < 6; $i++) {
                $consumoBimestralArray[] = $consumoBimestralReal;
            }
        }

        $horasSol = $this->factorService->obtenerHorasSolMensuales();
        $conversionKW = 0.001;
        $diasMes = 30;

        $produccionMensual = [];
        foreach ($horasSol as $horas) {
            $prod = $horas * $capacidadPanelW * $conversionKW * $diasMes * $cantidadPaneles;
            $produccionMensual[] = round($prod);
        }

        $produccionBimestral = [];
        for ($i = 0; $i < 12; $i += 2) {
            $produccionBimestral[] = $produccionMensual[$i] + $produccionMensual[$i + 1];
        }

        return [
            'consumo_mensual' => $consumoMensualArray,
            'consumo_bimestral' => $consumoBimestralArray,
            'produccion_mensual' => $produccionMensual,
            'produccion_bimestral' => $produccionBimestral,
            'categorias_mensual' => ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
            'categorias_bimestral' => ['Ene-Feb', 'Mar-Abr', 'May-Jun', 'Jul-Ago', 'Sep-Oct', 'Nov-Dic'],
        ];
    }

    /**
     * Construye la corrida financiera a 25 años para cotizaciones empresariales.
     *
     * Parte del subtotal y producción estimada; proyecta flujo de fondos, O&M,
     * ahorro y reposiciones de inversor en los años 8 y 16.
     *
     * @param Cotizacion $cotizacion Cotización empresarial con productos y tarifa.
     * @return array<int, array<string, mixed>> Filas anuales (año 0 al 25).
     */
    public function calcularCorridaFinanciera25Anios(Cotizacion $cotizacion): array
    {
        $cotizacion->load(['productos.productos.categoria', 'tarifa']);

        $totales = $cotizacion->calcularTotales();
        $subtotal = $totales['subtotal'];
        $tarifa = $cotizacion->tarifa;

        $panel = $cotizacion->productos->first(function ($item) {
            return $item->productos && $item->productos->categoria->tipo_producto_id == 1;
        });
        $inversor = $cotizacion->productos->first(function ($item) {
            return $item->productos && $item->productos->categoria->tipo_producto_id == 1;
        });

        $numPaneles = $panel->cantidad;
        $panelPotencia = $panel->productos->capacidad;
        $horasSol = $this->factorService->obtenerHorasSol() ?? 5;
        $produccionAnualAproximada = ($numPaneles * $panelPotencia * $horasSol) / 1000 * 60 * 6;
        $inversorPrecio = $inversor->precio_unitario;

        $InversionAntesDelIva = $subtotal * (-1);
        $impuestos = $subtotal * 0.185;
        $produccionAnualAproximadaTabla = $produccionAnualAproximada;
        $ConsumoAnualAproximado = $produccionAnualAproximadaTabla;
        $PrecioTarifaCFE = $tarifa->costo;
        $PagosAnualesCFEDespuesInversion = $tarifa->pago_anual;
        $OMEstimado = $numPaneles * 60;
        $CostoPorReposicionDeInversores = $inversorPrecio;
        $ahorroAnual = ($ConsumoAnualAproximado * (1 - 0.02)) * $PrecioTarifaCFE - $PagosAnualesCFEDespuesInversion;

        $DegradacionAño1 = 0.02;
        $DegradacionAño25 = 0.0055;
        $PagosDespuesPanelesSolares = 0.044;
        $crecimientoOM = 1.015;

        $flujoFondos = $InversionAntesDelIva + $impuestos;
        $tabla = [];

        $tabla[] = [
            'anio' => 0,
            'flujo_fondos' => $flujoFondos,
            'om' => 0,
            'ahorro_anual' => 0,
            'impuesto_deducible' => $impuestos,
        ];

        $respaldo_ahorro = null;
        $respaldo_om = null;

        for ($i = 1; $i <= 25; $i++) {
            $tabla[] = [
                'anio' => $i,
                'flujo_fondos' => $flujoFondos,
                'om' => $OMEstimado,
                'ahorro_anual' => $ahorroAnual,
                'impuesto_deducible' => 0,
            ];

            if ($i == 1) {
                $ahorroAnual = $ahorroAnual * (1 - $DegradacionAño1) * (1 + $PagosDespuesPanelesSolares);
                $OMEstimado = $OMEstimado * $crecimientoOM;
                $flujoFondos += $ahorroAnual;
            }

            if ($i > 1 && $i < 8) {
                $ahorroAnual = $ahorroAnual * (1 - $DegradacionAño25) * (1 + $PagosDespuesPanelesSolares);
                $OMEstimado = $OMEstimado * $crecimientoOM;
                $flujoFondos += $ahorroAnual;
            }

            if ($i == 8) {
                $respaldo_ahorro = $ahorroAnual;
                $respaldo_om = $OMEstimado;
                $OMEstimado = $OMEstimado * $crecimientoOM + $CostoPorReposicionDeInversores;
                $ahorroAnual = ($ahorroAnual * (1 - $DegradacionAño25) * (1 + $PagosDespuesPanelesSolares)) - $OMEstimado;
                $flujoFondos += $ahorroAnual;
            }

            if ($i == 9) {
                $OMEstimado = $respaldo_om * (1 + ($PagosDespuesPanelesSolares * 2));
                $ahorroAnual = $respaldo_ahorro * (1 - $DegradacionAño25) * (1 + $PagosDespuesPanelesSolares * 2);
                $flujoFondos += $ahorroAnual;
            }

            if ($i > 9 && $i < 16) {
                $OMEstimado = $OMEstimado * $crecimientoOM;
                $ahorroAnual = $ahorroAnual * (1 - $DegradacionAño25) * (1 + $PagosDespuesPanelesSolares);
                $flujoFondos += $ahorroAnual;
            }

            if ($i == 16) {
                $respaldo_ahorro = $ahorroAnual;
                $respaldo_om = $OMEstimado;
                $OMEstimado = $OMEstimado * $crecimientoOM + $CostoPorReposicionDeInversores;
                $ahorroAnual = ($ahorroAnual * (1 - $DegradacionAño25) * (1 + $PagosDespuesPanelesSolares)) - $OMEstimado;
                $flujoFondos += $ahorroAnual;
            }

            if ($i == 17) {
                $OMEstimado = $respaldo_om * (1 + ($PagosDespuesPanelesSolares * 2));
                $ahorroAnual = $respaldo_ahorro * (1 - $DegradacionAño25) * (1 + $PagosDespuesPanelesSolares * 2);
                $flujoFondos += $ahorroAnual;
            }

            if ($i > 17) {
                $OMEstimado = $OMEstimado * $crecimientoOM;
                $ahorroAnual = $ahorroAnual * (1 - $DegradacionAño25) * (1 + $PagosDespuesPanelesSolares);
                $flujoFondos += $ahorroAnual;
            }
        }

        return $tabla;
    }

    /**
     * Proyecta degradación del SFV y producción anual estimada a 25 años.
     *
     * Año 1: 2% de degradación. Años 2–25: 0.5% anual acumulado.
     * En empresarial convierte a MWh; en residencial mantiene kWh
     * (valores representativos si se indica).
     *
     * @param float $produccionAnualBase Producción anual base en kWh.
     * @param bool $esEmpresarial Si true, usa valores reales en MWh.
     * @return array{anios: int[], degradacion: float[], produccion: float[], unidad: string}
     */
    public function calcularGeneracionAnualEstimada(float $produccionAnualBase, bool $esEmpresarial): array
    {
        $baseKwh = $esEmpresarial
            ? $produccionAnualBase
            : ($produccionAnualBase > 0 ? $produccionAnualBase : 10000);

        $base = $esEmpresarial ? ($baseKwh / 1000) : $baseKwh;
        $unidad = $esEmpresarial ? 'MWh' : 'kWh';
        $decimales = $esEmpresarial ? 3 : 0;

        $anios = [];
        $degradaciones = [];
        $producciones = [];
        $factorRestante = 1.0;

        for ($i = 1; $i <= 25; $i++) {
            $factorRestante *= ($i === 1) ? (1 - 0.02) : (1 - 0.005);
            $degradacionAcumulada = (1 - $factorRestante) * 100;

            $anios[] = $i;
            $degradaciones[] = round($degradacionAcumulada, 2);
            $producciones[] = round($base * $factorRestante, $decimales);
        }

        return [
            'anios' => $anios,
            'degradacion' => $degradaciones,
            'produccion' => $producciones,
            'unidad' => $unidad,
        ];
    }
}
