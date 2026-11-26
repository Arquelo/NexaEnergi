<?php

namespace App\Http\Resources\Cotizaciones;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Transforma un registro de tarifa fuera de verano para DataTables/JSON.
 *
 * Expone consumo y límite usados en el catálogo.
 */
class TarifaFueraVeranoResource extends JsonResource
{
    /**
     * Convierte el recurso al arreglo de respuesta.
     *
     * @param Request $request Petición HTTP actual.
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'tarifa_id' => $this->tarifa_id,
            'consumo' => $this->consumo ?? '',
            'limite' => $this->limite ?? '',
        ];
    }
}
