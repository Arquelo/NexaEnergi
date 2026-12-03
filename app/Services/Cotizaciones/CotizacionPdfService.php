<?php

namespace App\Services\Cotizaciones;

use App\Http\Controllers\SistemaController;
use App\Models\Cotizaciones\Cotizacion;
use App\Models\Cotizaciones\CotizacionProducto;
use App\Models\Cotizaciones\Tarifa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

/**
 * Genera y previsualiza el PDF de una cotización.
 *
 * Orquesta datos generales, cálculos de negocio, gráficas QuickChart
 * y el render DomPDF (residencial o empresarial).
 */
class CotizacionPdfService
{
    /**
     * Inyecta servicios de gráficas y cálculo de cotización.
     *
     * @param CotizacionGraficaService $graficaService Generación de imágenes de gráficas.
     * @param CotizacionCalculoService $calculoService Reglas de negocio e indicadores.
     */
    public function __construct(
        protected CotizacionGraficaService $graficaService,
        protected CotizacionCalculoService $calculoService,
        protected TarifaService $tarifaService
    ) {}

    /**
     * Arma vista y payload de datos para renderizar el PDF.
     *
     * Calcula indicadores, series gráficas, totales, servicios asociados
     * y corrida financiera (si es empresarial) listos para la plantilla Blade.
     *
     * @param Cotizacion $cotizacion Cotización a documentar.
     * @return array{vista: string, datos: array<string, mixed>} Vista Blade y variables.
     */
    public function construirDatos(Cotizacion $cotizacion): array
    {
        $cotizacion->load('cliente', 'tarifa', 'servicios');

        $rutaInstalacionPrevista = $cotizacion->cliente->instalacion_prevista
            ? storage_path('app/' . $cotizacion->cliente->instalacion_prevista)
            : null;

        $datos_generales = [
            "cliente" => $cotizacion->cliente->nombre,
            "direccion" => $cotizacion->direccion,
            "comercial" => Auth::user()?->email ?? 'Luis Ernesto',
            "fecha_inicial" => $cotizacion->fecha_inicial,
            "fecha_final" => $cotizacion->fecha_final,
            "descuento" => $cotizacion->cliente->descuento ? true : false,
            "instalacion_prevista_path" => ($rutaInstalacionPrevista && file_exists($rutaInstalacionPrevista))
                ? $rutaInstalacionPrevista
                : null,
        ];

        $propuesta_cotizacion = CotizacionProducto::with('productos')
            ->cotizacionId($cotizacion)
            ->ordenadoPorJerarquia()
            ->get();

        $servicios = $cotizacion->servicios()
            ->orderBy('orden')
            ->get()
            ->map(function ($servicio) {
                $rutaImagen = $servicio->imagen
                    ? storage_path('app/' . $servicio->imagen)
                    : null;

                $servicio->imagen_path = ($rutaImagen && file_exists($rutaImagen))
                    ? $rutaImagen
                    : null;

                return $servicio;
            });

        $datos_clave = $this->calculoService->calcularDatosClave($cotizacion->id);
        $graficas = $this->calculoService->calcularGraficas($cotizacion);

        $grafica_path = $this->graficaService->generarConsumoProduccion(
            $graficas['consumo_mensual'],
            $graficas['produccion_mensual'],
            $graficas['consumo_bimestral'],
            $graficas['produccion_bimestral'],
            $cotizacion->recibo_id
        );

        $esMensual = (int) $cotizacion->recibo_id === 1;
        $tabla_consumo_produccion = [];
        if ($graficas) {
            $meses = $esMensual
                ? $graficas['categorias_mensual']
                : $graficas['categorias_bimestral'];
            $consumos = $esMensual
                ? $graficas['consumo_mensual']
                : $graficas['consumo_bimestral'];
            $producciones = $esMensual
                ? $graficas['produccion_mensual']
                : $graficas['produccion_bimestral'];

            foreach ($meses as $i => $mes) {
                $tabla_consumo_produccion[] = [
                    'mes' => $mes,
                    'consumo' => $consumos[$i] ?? 0,
                    'produccion' => $producciones[$i] ?? 0,
                ];
            }
        }

        $totales = $cotizacion->calcularTotales();

        $informacion_tarifa = Tarifa::with(
            'tarifaDetalle',
            'tarifaFueraVerano',
            'tarifaVerano',
            'tarifaInformacionDac',
            'tarifaEmpresarialConfigurcion',
            'tarifaResidencialConfiguracion'
        )->findOrFail($cotizacion->tarifa_id);

        $tipoTarifaId = (int) $cotizacion->tarifa->tipo_tarifa_id;

        $informacion_tarifa->tarifas_residenciales_dac = $tipoTarifaId === 1
            ? $this->tarifaService->getTarifasResidencialesParaDac($informacion_tarifa)
            : collect();

        $esEmpresarial = $tipoTarifaId === 2;
        $vista = $esEmpresarial
            ? 'cotizacion.pdfs.empresarial.archivo'
            : 'cotizacion.pdfs.residencial.archivo';

        $corrida_finaciera_25_anios = $esEmpresarial
            ? $this->calculoService->calcularCorridaFinanciera25Anios($cotizacion)
            : null;

        $grafica_corrida_finaciera_25_anios_path = $esEmpresarial
            ? $this->graficaService->generarFlujoFondos($corrida_finaciera_25_anios)
            : null;

        $produccionBaseKwh = is_array($datos_clave)
            ? (float) ($datos_clave['produccion_anual_aproximada'] ?? 0)
            : 0;

        $serie_generacion_anual = $this->calculoService->calcularGeneracionAnualEstimada(
            $produccionBaseKwh,
            $esEmpresarial
        );

        $grafica_generacion_anual = $this->graficaService->generarGeneracionAnualEstimada(
            $serie_generacion_anual
        );

        return [
            'vista' => $vista,
            'datos' => [
                "datos_generales" => $datos_generales,
                "propuesta_cotizacion" => $propuesta_cotizacion,
                "informacion_tarifa" => $informacion_tarifa,
                "datos_clave" => $datos_clave,
                "totales" => $totales,
                "grafica_consumo_produccion" => $grafica_path,
                "tabla_consumo_produccion" => $tabla_consumo_produccion,
                "tipo_tarifa_id" => $tipoTarifaId,
                "corrida_finaciera_25_anios" => $corrida_finaciera_25_anios,
                "grafica_corrida_finaciera_25_anios_path" => $grafica_corrida_finaciera_25_anios_path,
                "grafica_generacion_anual" => $grafica_generacion_anual,
                "servicios" => $servicios,
            ],
        ];
    }

    /**
     * Genera el PDF, lo guarda en storage y actualiza pdf_path.
     *
     * Renderiza con DomPDF, sube el archivo al disco public y retorna
     * la URL segura del documento.
     *
     * @param Cotizacion $cotizacion Cotización a documentar.
     * @return string URL segura del PDF generado.
     */
    public function generarYGuardar(Cotizacion $cotizacion): string
    {
        $payload = $this->construirDatos($cotizacion);
        $pdf = Pdf::loadView($payload['vista'], $payload['datos']);

        $nombreArchivo = $cotizacion->numero_servicio;
        $directorioPdfs = storage_path('app/public/pdfs');
        if (!is_dir($directorioPdfs)) {
            mkdir($directorioPdfs, 0755, true);
        }
        $rutaPdf = "{$directorioPdfs}/{$nombreArchivo}.pdf";
        $pdf->save($rutaPdf);

        $rutaPath = $cotizacion->subirArchivo($rutaPdf, 'cotizaciones');
        $cotizacion->update(['pdf_path' => $rutaPath]);
        $cotizacion->refresh();

        // URL firmada para descarga web; pdf_path relativo queda en el modelo.
        return SistemaController::generarUrlDocumentoPdf($nombreArchivo);
    }

    /**
     * Garantiza que exista el PDF en disco y pdf_path en BD.
     *
     * Si no hay ruta, o la ruta apunta a un archivo borrado (p. ej. redeploy
     * en Railway con disco efímero), regenera el PDF.
     */
    public function asegurarPdfEnDisco(Cotizacion $cotizacion): string
    {
        $ruta = $cotizacion->pdf_path;

        if (filled($ruta) && Storage::disk('public')->exists($ruta)) {
            return SistemaController::generarUrlDocumentoPdf($cotizacion->numero_servicio);
        }

        return $this->generarYGuardar($cotizacion);
    }

    /**
     * Emite una vista previa del PDF sin persistirlo.
     *
     * Usa los mismos datos que la generación formal y hace stream al cliente.
     *
     * @param Cotizacion $cotizacion Cotización a previsualizar.
     * @return mixed Respuesta stream del PDF (DomPDF).
     */
    public function streamVistaPrevia(Cotizacion $cotizacion)
    {
        $payload = $this->construirDatos($cotizacion);

        return Pdf::loadView($payload['vista'], $payload['datos'])->stream("vista_previa.pdf");
    }
}
