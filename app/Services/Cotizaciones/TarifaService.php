<?php

namespace App\Services\Cotizaciones;

use App\Models\Cotizaciones\Tarifa;
use App\Models\Cotizaciones\TarifaDetalle;
use App\Models\Cotizaciones\TarifaEmpresarialConfiguracion;
use App\Models\Cotizaciones\TarifaFueraVerano;
use App\Models\Cotizaciones\TarifaInformacionDac;
use App\Models\Cotizaciones\TarifaResidencialConfiguracion;
use App\Models\Cotizaciones\TarifaVerano;
use App\Models\Cotizaciones\TipoTarifa;
use App\Services\Agentes\AgentModelResolver;
use App\Services\Agentes\AgentQueryOptions;
use App\Services\Agentes\AppliesAgentQuery;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use RuntimeException;

/**
 * Gestiona el catálogo de tarifas y su configuración relacionada.
 *
 * Incluye CRUD, generación de configuración base (verano, detalles, DAC, PDF)
 * y consultas auxiliares para el PDF de cotización.
 */
class TarifaService
{
    use AppliesAgentQuery;

    public const AGENT_SORT_COLUMNS = [
        'id',
        'tarifa',
        'costo',
        'tipo_tarifa_id',
        'created_at',
        'updated_at',
    ];

    public function __construct(
        protected AgentModelResolver $agentModelResolver
    ) {}

    /**
     * Lista tarifas con filtros opcionales.
     *
     * Carga tipo y configuraciones PDF; filtra por nombre y tipo_tarifa_id.
     *
     * @param string|null $tarifa Filtro parcial por nombre de tarifa.
     * @param mixed $tipoTarifaId Filtro por tipo de tarifa.
     * @return Collection<int, Tarifa>
     */
    public function listar(?string $tarifa = null, $tipoTarifaId = null): Collection
    {
        return Tarifa::with(
            'tipoTarifa',
            'tarifaEmpresarialConfigurcion',
            'tarifaResidencialConfiguracion'
        )
            ->tarifa($tarifa)
            ->tipoTarifaId($tipoTarifaId)
            ->get();
    }

    /**
     * @param array<string, mixed> $filtros
     * @return Collection<int, Tarifa>
     */
    public function buscarParaAgente(array $filtros): Collection
    {
        $options = AgentQueryOptions::fromArray($filtros, self::AGENT_SORT_COLUMNS);
        $query = $this->baseAgentQuery($filtros)->with(
            'tipoTarifa',
            'tarifaEmpresarialConfigurcion',
            'tarifaResidencialConfiguracion'
        );

        return $this->applyAgentQuery($query, $options)->get();
    }

    /**
     * @param array<string, mixed> $criterios
     */
    public function resolverUnicoParaAgente(array $criterios): Tarifa
    {
        /** @var Tarifa */
        return $this->agentModelResolver->resolveUniqueOrFail(
            $this->baseAgentQuery($criterios),
            'tarifa'
        );
    }

    /**
     * @param array<string, mixed> $filtros
     */
    protected function baseAgentQuery(array $filtros): Builder
    {
        $query = Tarifa::query();

        if (! empty($filtros['id'])) {
            $query->where('id', $filtros['id']);
        }

        $tarifa = $filtros['buscar_tarifa'] ?? $filtros['tarifa'] ?? null;
        $tipoTarifaId = $filtros['tipo_tarifa_id'] ?? null;

        return $query
            ->tarifa($tarifa)
            ->tipoTarifaId($tipoTarifaId);
    }

    /**
     * Obtiene los tipos de tarifa para filtros y formularios.
     *
     * @return Collection<int, TipoTarifa>
     */
    public function tiposTarifa(): Collection
    {
        return TipoTarifa::all();
    }

    /**
     * Crea una tarifa y genera su configuración base relacionada.
     *
     * @param array<string, mixed> $datos Campos validados de la tarifa.
     * @return Tarifa Tarifa creada.
     *
     * @throws RuntimeException Si no se pudo crear el registro o la configuración.
     */
    public function crear(array $datos): Tarifa
    {
        $tarifa = Tarifa::create($datos);

        if (!$tarifa) {
            throw new RuntimeException('Hubo un problema al momento de realizar la operación');
        }

        if (!$this->crearConfiguracionBase($tarifa)) {
            throw new RuntimeException('Hubo un problema al crear la configuración base de la tarifa');
        }

        return $tarifa;
    }

    /**
     * Actualiza los datos principales de una tarifa.
     *
     * @param Tarifa $tarifa Tarifa a actualizar.
     * @param array<string, mixed> $datos Campos validados.
     * @return void
     *
     * @throws RuntimeException Si falla la actualización.
     */
    public function actualizar(Tarifa $tarifa, array $datos): void
    {
        if (!$tarifa->update($datos)) {
            throw new RuntimeException('Hubo un problema al momento de realizar la operación');
        }
    }

    /**
     * Elimina una tarifa del catálogo.
     *
     * @param Tarifa $tarifa Tarifa a eliminar.
     * @return void
     *
     * @throws RuntimeException Si falla la eliminación.
     */
    public function eliminar(Tarifa $tarifa): void
    {
        if (!$tarifa->delete()) {
            throw new RuntimeException('Hubo un problema al momento de realizar la operación');
        }
    }

    /**
     * Actualiza la configuración PDF residencial.
     *
     * @param TarifaResidencialConfiguracion $config Configuración a actualizar.
     * @param array<string, mixed> $datos Campos validados del PDF residencial.
     * @return void
     *
     * @throws RuntimeException Si falla la actualización.
     */
    public function actualizarPdfResidencial(TarifaResidencialConfiguracion $config, array $datos): void
    {
        if (!$config->update($datos)) {
            throw new RuntimeException('Hubo un problema al momento de realizar la operación');
        }
    }

    /**
     * Actualiza la configuración PDF empresarial.
     *
     * @param TarifaEmpresarialConfiguracion $config Configuración a actualizar.
     * @param array<string, mixed> $datos Campos validados del PDF empresarial.
     * @return void
     *
     * @throws RuntimeException Si falla la actualización.
     */
    public function actualizarPdfEmpresarial(TarifaEmpresarialConfiguracion $config, array $datos): void
    {
        if (!$config->update($datos)) {
            throw new RuntimeException('Hubo un problema al momento de realizar la operación');
        }
    }

    /**
     * Genera toda la configuración inicial de una tarifa recién creada.
     *
     * Crea verano, fuera de verano, detalles, DAC (si aplica) y config PDF
     * según el tipo residencial o empresarial.
     *
     * @param Tarifa $tarifa Tarifa recién creada.
     * @return bool True si todas las partes se crearon correctamente.
     */
    public function crearConfiguracionBase(Tarifa $tarifa): bool
    {
        $tarifaVerano = $this->crearTarifaVerano($tarifa->id);
        $tarifaFueraVerano = $this->crearTarifaFueraVerano($tarifa->id);
        $tarifaDetalle = $this->crearTarifaDetalle($tarifa->id);

        $tarifaInformacionDac = true;
        if ($tarifa->aplica_informacion_dac) {
            $tarifaInformacionDac = $this->crearTarifaInformacionDac($tarifa->id);
        }

        $tarifaPdf = $tarifa->tipo_tarifa_id == 1
            ? $this->crearConfiguracionPdfResidencial($tarifa)
            : $this->crearConfiguracionPdfEmpresarial($tarifa);

        return $tarifaVerano && $tarifaFueraVerano && $tarifaDetalle && $tarifaInformacionDac && $tarifaPdf;
    }

    /**
     * Lista tarifas residenciales (excepto la actual) para el PDF DAC.
     *
     * Solo incluye tarifas con kwh_anual configurado mayor a cero.
     *
     * @param Tarifa $tarifa Tarifa actual a excluir.
     * @return array<int, array{tarifa: string, limite_consumo_dac: string}>
     */
    public function getTarifasResidencialesParaDac(Tarifa $tarifa): array
    {
        return Tarifa::with('tarifaResidencialConfiguracion')
            ->tipoTarifaId(1)
            ->exceptoId($tarifa)
            ->conKwhAnualResidencial()
            ->get()
            ->map(function ($item) {
                return [
                    'tarifa' => $item->tarifa ? 'Tarifa ' . $item->tarifa : 'N/A',
                    'limite_consumo_dac' => $item->tarifaResidencialConfiguracion->kwh_anual
                        ? number_format($item->tarifaResidencialConfiguracion->kwh_anual, 0) . ' kwh anual'
                        : 'N/A',
                ];
            })
            ->toArray();
    }

    /**
     * Crea los registros base de tarifa verano.
     *
     * @param int $tarifaId ID de la tarifa padre.
     * @return bool True al completar la creación.
     */
    protected function crearTarifaVerano(int $tarifaId): bool
    {
        $data = [
            ['consumo' => 'Consumo Basico', 'limite' => '-', 'tarifa_id' => $tarifaId],
            ['consumo' => 'Consumo Intermedio Bajo', 'limite' => '-', 'tarifa_id' => $tarifaId],
            ['consumo' => 'Consumo Intermedio Alto', 'limite' => '-', 'tarifa_id' => $tarifaId],
            ['consumo' => 'Consumo Excedente', 'limite' => '-', 'tarifa_id' => $tarifaId],
        ];

        foreach ($data as $registro) {
            TarifaVerano::create($registro);
        }

        return true;
    }

    /**
     * Crea los registros base de tarifa fuera de verano.
     *
     * @param int $tarifaId ID de la tarifa padre.
     * @return bool True al completar la creación.
     */
    protected function crearTarifaFueraVerano(int $tarifaId): bool
    {
        $data = [
            ['consumo' => 'Consumo Basico', 'limite' => '-', 'tarifa_id' => $tarifaId],
            ['consumo' => 'Consumo Intermedio', 'limite' => '-', 'tarifa_id' => $tarifaId],
            ['consumo' => 'Consumo Excedente', 'limite' => '-', 'tarifa_id' => $tarifaId],
        ];

        foreach ($data as $registro) {
            TarifaFueraVerano::create($registro);
        }

        return true;
    }

    /**
     * Crea los 12 detalles mensuales de consumo en cero.
     *
     * @param int $tarifaId ID de la tarifa padre.
     * @return bool True al completar la creación.
     */
    protected function crearTarifaDetalle(int $tarifaId): bool
    {
        $meses = [
            'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
            'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre',
        ];

        foreach ($meses as $mes) {
            TarifaDetalle::create([
                'mes' => $mes,
                'consumo_basico' => 0.00,
                'consumo_intermedio_bajo' => 0.00,
                'consumo_intermedio_alto' => 0.00,
                'consumo_excedente' => 0.00,
                'tarifa_id' => $tarifaId,
            ]);
        }

        return true;
    }

    /**
     * Crea los registros DAC por región en cero.
     *
     * @param int $tarifaId ID de la tarifa padre.
     * @return bool True al completar la creación.
     */
    protected function crearTarifaInformacionDac(int $tarifaId): bool
    {
        $regiones = [
            'Central',
            'Noroeste',
            'Norte y Noreste',
            'Sur y Peninsular',
            'Baja California',
            'Baja California Sur',
        ];

        foreach ($regiones as $region) {
            TarifaInformacionDac::create([
                'tarifa_id' => $tarifaId,
                'region' => $region,
                'cargo_mensual' => 0.00,
                'cargo_energia' => 0.00,
            ]);
        }

        return true;
    }

    /**
     * Crea la configuración PDF por defecto para tarifa residencial.
     *
     * @param Tarifa $tarifa Tarifa residencial.
     * @return bool True al crear el registro.
     */
    protected function crearConfiguracionPdfResidencial(Tarifa $tarifa): bool
    {
        TarifaResidencialConfiguracion::create([
            'tarifa_id' => $tarifa->id,
            'kwh_mensuales' => 0,
            'kwh_anual' => 0,
            'mostrar_descripcion_tarifa_domestica' => true,
            'mostrar_descripcion_tarifa_dac' => (bool) $tarifa->aplica_informacion_dac,
            'promedio_consumo_mensual' => 0,
            'promedio_consumo_bimestral' => 0,
            'temperatura_promedio_verano' => 0,
            'subsidio_general' => true,
            'subsidio_verano' => false,
            'mostrar_detalles_generales' => true,
            'mostrar_consumo_fijo_anual' => true,
            'mostrar_consumo_temporada' => false,
            'mostrar_detalles_fuera_verano' => true,
            'mostrar_detalles_verano' => false,
            'mostrar_precios' => false,
            'mostrar_requisitos_salida_dac' => (bool) $tarifa->aplica_informacion_dac,
        ]);

        return true;
    }

    /**
     * Crea la configuración PDF por defecto para tarifa empresarial.
     *
     * @param Tarifa $tarifa Tarifa empresarial.
     * @return bool True al crear el registro.
     */
    protected function crearConfiguracionPdfEmpresarial(Tarifa $tarifa): bool
    {
        TarifaEmpresarialConfiguracion::create([
            'tarifa_id' => $tarifa->id,
            'descripcion_siglas' => ' - ',
            'limite_demanda_kw' => 0,
            'mostrar_mensaje_promocional' => false,
            'mostrar_demanda_poca_tension' => false,
            'mostrar_demanda_media_tension' => true,
            'mostrar_demanda_alta_tension' => false,
        ]);

        return true;
    }
}
