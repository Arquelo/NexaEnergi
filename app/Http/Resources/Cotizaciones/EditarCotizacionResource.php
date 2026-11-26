<?php

namespace App\Http\Resources\Cotizaciones;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EditarCotizacionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'producto' => $this->productos->producto ?? '',
            'caracteristicas' => $this->productos->caracteristicas ?? '',
            'unidades' => $this->cantidad ?? 0,
            'tipo_producto' => $this->productos->categoria->categoria ?? '',
            'precio_unitario' => '$' . (number_format($this->precio_unitario, 2)) ?? 0,
            'total' => '$' . (number_format($this->precio_unitario * $this->cantidad, 2)) ?? 0,
            'es_eliminable' => $this->productos->categoria->tipo_producto_id == 1 || $this->productos->categoria->tipo_producto_id == 2 ? false : true,
        ];
    }
}
