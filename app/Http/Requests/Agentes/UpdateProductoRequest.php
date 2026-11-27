<?php

namespace App\Http\Requests\Agentes;

use App\Models\Cotizaciones\Categoria;
use App\Models\Cotizaciones\Moneda;
use Illuminate\Validation\Rule;

class UpdateProductoRequest extends AgentFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'producto' => ['required', 'string'],
            'caracteristicas' => ['required', 'string'],
            'precio_mxn' => ['required', 'numeric'],
            'precio_usd' => ['required', 'numeric'],
            'moneda_id' => ['required', Rule::exists(Moneda::class, 'id')],
            'descuento' => ['required', 'integer'],
            'marca' => ['required', 'string'],
            'capacidad' => ['required', 'numeric'],
            'categoria_id' => ['required', Rule::exists(Categoria::class, 'id')],
            'consumo_bimestral' => ['required', 'numeric'],
            'orden' => ['required', 'numeric'],
        ];
    }
}
