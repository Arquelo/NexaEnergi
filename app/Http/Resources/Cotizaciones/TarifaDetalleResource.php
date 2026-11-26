<?php

namespace App\Http\Resources\Cotizaciones;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Transforma un detalle de tarifa para DataTables/JSON.
 *
 * Expone mes y rangos de consumo usados en el catálogo.
 */
class TarifaDetalleResource extends JsonResource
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
            'mes' => $this->mes ?? '',
            'consumo_basico' => $this->consumo_basico,
            'consumo_intermedio_bajo' => $this->consumo_intermedio_bajo,
            'consumo_intermedio_alto' => $this->consumo_intermedio_alto,
            'consumo_excedente' => $this->consumo_excedente,
        ];
    }
}
