<?php

namespace App\Services\Cotizaciones;

use App\Models\Cotizaciones\Tarifa;
use App\Models\Cotizaciones\TarifaFueraVerano;
use Illuminate\Support\Collection;
use RuntimeException;

/**
 * Gestiona los registros de tarifa fuera de verano.
 *
 * Lista por tarifa y actualiza consumo/límite.
 */
class TarifaFueraVeranoService
{
    /**
     * Lista los registros fuera de verano de una tarifa.
     *
     * @param Tarifa $tarifa Tarifa padre.
     * @return Collection<int, TarifaFueraVerano>
     */
    public function listarPorTarifa(Tarifa $tarifa): Collection
    {
        return TarifaFueraVerano::tarifaId($tarifa)->get();
    }

    /**
     * Actualiza consumo y límite de un registro fuera de verano.
     *
     * @param TarifaFueraVerano $registro Registro a actualizar.
     * @param array<string, mixed> $datos Campos validados (consumo, limite).
     * @return void
     *
     * @throws RuntimeException Si falla la actualización.
     */
    public function actualizar(TarifaFueraVerano $registro, array $datos): void
    {
        if (!$registro->update($datos)) {
            throw new RuntimeException('Hubo un problema al momento de realizar la operación');
        }
    }
}
