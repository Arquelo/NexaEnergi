<?php

namespace App\Services\Cotizaciones;

use App\Models\Cotizaciones\Tarifa;
use App\Models\Cotizaciones\TarifaDetalle;
use Illuminate\Support\Collection;
use RuntimeException;

/**
 * Gestiona los detalles mensuales de consumo de una tarifa.
 *
 * Lista por tarifa y actualiza rangos de consumo.
 */
class TarifaDetalleService
{
    /**
     * Lista los detalles de consumo de una tarifa.
     *
     * @param Tarifa $tarifa Tarifa padre.
     * @return Collection<int, TarifaDetalle>
     */
    public function listarPorTarifa(Tarifa $tarifa): Collection
    {
        return TarifaDetalle::tarifaId($tarifa)->get();
    }

    /**
     * Actualiza los rangos de consumo de un detalle.
     *
     * @param TarifaDetalle $detalle Registro a actualizar.
     * @param array<string, mixed> $datos Campos validados de consumos.
     * @return void
     *
     * @throws RuntimeException Si falla la actualización.
     */
    public function actualizar(TarifaDetalle $detalle, array $datos): void
    {
        if (!$detalle->update($datos)) {
            throw new RuntimeException('Hubo un problema al momento de realizar la operación');
        }
    }
}
