<?php

namespace App\Services\Cotizaciones;

use App\Models\Cotizaciones\Tarifa;
use App\Models\Cotizaciones\TarifaVerano;
use Illuminate\Support\Collection;
use RuntimeException;

/**
 * Gestiona los registros de tarifa verano.
 *
 * Lista por tarifa y actualiza consumo/límite.
 */
class TarifaVeranoService
{
    /**
     * Lista los registros de verano de una tarifa.
     *
     * @param Tarifa $tarifa Tarifa padre.
     * @return Collection<int, TarifaVerano>
     */
    public function listarPorTarifa(Tarifa $tarifa): Collection
    {
        return TarifaVerano::tarifaId($tarifa)->get();
    }

    /**
     * Actualiza consumo y límite de un registro de verano.
     *
     * @param TarifaVerano $registro Registro a actualizar.
     * @param array<string, mixed> $datos Campos validados (consumo, limite).
     * @return void
     *
     * @throws RuntimeException Si falla la actualización.
     */
    public function actualizar(TarifaVerano $registro, array $datos): void
    {
        if (!$registro->update($datos)) {
            throw new RuntimeException('Hubo un problema al momento de realizar la operación');
        }
    }
}
