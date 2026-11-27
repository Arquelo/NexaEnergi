<?php

namespace App\Http\Resources\Agentes;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductoResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'producto' => $this->producto,
            'caracteristicas' => $this->caracteristicas,
            'marca' => $this->marca,
            'capacidad' => $this->capacidad,
            'precio_mxn' => (float) $this->precio_mxn,
            'precio_usd' => (float) $this->precio_usd,
            'descuento' => (int) $this->descuento,
            'consumo_bimestral' => (float) $this->consumo_bimestral,
            'orden' => (int) $this->orden,
            'moneda_id' => $this->moneda_id,
            'moneda' => $this->moneda?->moneda,
            'categoria_id' => $this->categoria_id,
            'categoria' => $this->categoria?->categoria,
            'tipo_producto_id' => $this->categoria?->tipo_producto_id,
            'tipo_producto' => $this->categoria?->tipoProducto?->tipo_producto,
        ];
    }
}
