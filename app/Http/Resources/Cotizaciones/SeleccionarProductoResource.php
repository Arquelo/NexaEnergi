<?php

namespace App\Http\Resources\Cotizaciones;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SeleccionarProductoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'producto' => $this->producto ?? '',
            'caracteristicas' => $this->caracteristicas ?? '',
            'precio_mxn' => $this->precio_mxn !== null ? ('$' . number_format($this->precio_mxn, 2)) : '$0.00',
            'precio_usd' => $this->precio_usd !== null ? ('$' . number_format($this->precio_usd, 2)) : '$0.00',
            'moneda' => $this->moneda->moneda ?? '',
            'descuento' => $this->descuento !== null ? $this->descuento . '%' : '0%',
            'marca' => $this->marca ?? '',
            'capacidad' => $this->capacidad !== null ? $this->capacidad . 'W' : '',
            'categoria' => $this->categoria->categoria ?? '',
            'consumo_bimestral' => $this->consumo_bimestral !== null ? number_format($this->consumo_bimestral, 2) : '0.00',
            'foto' => $this->foto ? asset('storage/' . $this->foto) : asset('storage/no-image.png'),
            'precio_final' => $this->precio_final !== null ? ('$' . number_format($this->precio_final, 2)) : '$0.00' ,
            'descuento_activo' => $this->descuento_activo ?? false,
        ];
    }
}
