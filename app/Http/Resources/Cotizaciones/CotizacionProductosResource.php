<?php

namespace App\Http\Resources\Cotizaciones;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CotizacionProductosResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'producto' => $this->productos->producto ?? '',
            'precio_unitario' => '$' . (number_format($this->precio_unitario, 2)) ?? 0,
            'unidades' => $this->cantidad ?? 0,
            'total' => '$' . (number_format($this->precio_unitario * $this->cantidad, 2)) ?? 0,
        ];
    }
}
