<?php

namespace App\Http\Resources\Cotizaciones;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductosInicialesResource extends JsonResource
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
            'producto' => $this->producto->producto ?? '',
            'precio_mxn' => '$' . (number_format($this->producto->precio_mxn, 2)) ?? 0,
            'categoria' => $this->producto->categoria->categoria ?? '',
            'sincroniza_con_paneles' => $this->sincroniza_con_paneles == true ? 'Sí' : 'No',
        ];
    }
}
