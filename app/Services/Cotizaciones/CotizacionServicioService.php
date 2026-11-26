<?php

namespace App\Services\Cotizaciones;

use App\Models\Cotizaciones\Cotizacion;
use App\Models\Cotizaciones\CotizacionServicio;
use App\Models\Cotizaciones\Servicio;
use Illuminate\Support\Collection;
use RuntimeException;

/**
 * Gestiona los servicios asociados a una cotización.
 *
 * Incluye asignación por defecto según tipo de tarifa, listado,
 * alta y baja de servicios cotizados.
 */
class CotizacionServicioService
{
    /**
     * Tipo de tarifa empresarial: se asignan todos los servicios al crear.
     */
    public const TIPO_TARIFA_EMPRESARIAL = 2;

    /**
     * Asigna servicios por defecto según el tipo de tarifa de la cotización.
     *
     * Empresarial (tipo 2): adjunta todos los servicios del catálogo.
     * Residencial u otros: no asigna servicios.
     *
     * @param Cotizacion $cotizacion Cotización recién creada (con tarifa cargable).
     * @return void
     */
    public function asignarPorDefecto(Cotizacion $cotizacion): void
    {
        $cotizacion->loadMissing('tarifa');

        if ((int) ($cotizacion->tarifa?->tipo_tarifa_id) !== self::TIPO_TARIFA_EMPRESARIAL) {
            return;
        }

        $servicioIds = Servicio::query()->orderBy('orden')->pluck('id');

        if ($servicioIds->isEmpty()) {
            return;
        }

        $cotizacion->servicios()->syncWithoutDetaching($servicioIds->all());
    }

    /**
     * Lista los servicios asociados a una cotización.
     *
     * @param int $cotizacionId ID de la cotización.
     * @return Collection<int, CotizacionServicio>
     */
    public function listarDeCotizacion(int $cotizacionId): Collection
    {
        return CotizacionServicio::with('servicio')
            ->cotizacionId($cotizacionId)
            ->whereHas('servicio')
            ->get()
            ->sortBy(fn (CotizacionServicio $item) => $item->servicio?->orden ?? 0)
            ->values();
    }

    /**
     * Obtiene servicios del catálogo aún no asignados a la cotización.
     *
     * @param int $cotizacionId ID de la cotización.
     * @return Collection<int, Servicio>
     */
    public function serviciosDisponibles(int $cotizacionId): Collection
    {
        $asignados = CotizacionServicio::cotizacionId($cotizacionId)
            ->pluck('servicio_id');

        return Servicio::query()
            ->whereNotIn('id', $asignados)
            ->orderBy('orden')
            ->get();
    }

    /**
     * Asocia un servicio a la cotización.
     *
     * @param array<string, mixed> $datos Campos validados (cotizacion_id, servicio_id).
     * @return CotizacionServicio Registro creado.
     *
     * @throws RuntimeException Si no se pudo crear el registro.
     */
    public function crear(array $datos): CotizacionServicio
    {
        $registro = CotizacionServicio::create($datos);

        if (!$registro) {
            throw new RuntimeException('Hubo un problema al momento de realizar la operación');
        }

        return $registro;
    }

    /**
     * Elimina la asociación de un servicio con la cotización.
     *
     * @param CotizacionServicio $cotizacionServicio Registro pivote a eliminar.
     * @return void
     *
     * @throws RuntimeException Si falla la eliminación.
     */
    public function eliminar(CotizacionServicio $cotizacionServicio): void
    {
        if (!$cotizacionServicio->delete()) {
            throw new RuntimeException('Hubo un problema al momento de realizar la operación');
        }
    }
}
