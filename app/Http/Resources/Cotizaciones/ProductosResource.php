<?php

namespace App\Http\Resources\Cotizaciones;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductosResource extends JsonResource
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
            'producto' => $this->producto ?? '',
            'caracteristicas' => $this->caracteristicas ?? '',
            'precio_mxn' => '$' . (number_format($this->precio_mxn, 2)) ?? 0,
            'precio_usd' => '$' . (number_format($this->precio_usd, 2)) ?? 0,
            'moneda' => $this->moneda->moneda ?? '',
            'descuento' => '%' . ($this->descuento ?? ''),
            'marca' => $this->marca ?? '',
            'capacidad' => $this->capacidad ?? '',
            'categoria' => $this->categoria->categoria ?? '',
            'consumo_bimestral' => '$' . (number_format($this->consumo_bimestral, 2)) ?? 0,
            'orden' => $this->orden ?? 0,
            'foto' => $this->foto ? asset('storage/' . $this->foto) : asset('storage/no-image.png'),
        ];
    }
}
