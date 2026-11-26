<?php

namespace App\Http\Resources\Cotizaciones;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoriaResource extends JsonResource
{
    /**
     * Usos: 1 - CatCategoriaCotroller@index
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            // Definicion de los datos provenientes de la categoria
            'id' => $this->id,
            'categoria' => $this->categoria ?? '',
            'tipo_producto' => $this->tipoProducto->tipo_producto ?? '',
        ];
    }
}
