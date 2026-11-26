<?php

namespace App\Services\Cotizaciones;

use App\Models\Cotizaciones\Tarifa;
use App\Models\Cotizaciones\TarifaInformacionDac;
use Illuminate\Support\Collection;
use RuntimeException;

/**
 * Gestiona la información DAC asociada a una tarifa.
 *
 * Lista registros por tarifa y actualiza cargos mensuales/energía.
 */
class TarifaInformacionDacService
{
    /**
     * Lista la información DAC de una tarifa.
     *
     * @param Tarifa $tarifa Tarifa padre.
     * @return Collection<int, TarifaInformacionDac>
     */
    public function listarPorTarifa(Tarifa $tarifa): Collection
    {
        return TarifaInformacionDac::tarifaId($tarifa)->get();
    }

    /**
     * Actualiza los cargos DAC de un registro.
     *
     * @param TarifaInformacionDac $registro Registro DAC a actualizar.
     * @param array<string, mixed> $datos Campos validados (cargo_mensual, cargo_energia).
     * @return void
     *
     * @throws RuntimeException Si falla la actualización.
     */
    public function actualizar(TarifaInformacionDac $registro, array $datos): void
    {
        if (!$registro->update($datos)) {
            throw new RuntimeException('Hubo un problema al momento de realizar la operación');
        }
    }
}
