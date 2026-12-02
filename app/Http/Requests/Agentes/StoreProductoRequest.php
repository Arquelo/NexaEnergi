<?php

namespace App\Http\Requests\Agentes;

use App\Models\Cotizaciones\Categoria;
use App\Models\Cotizaciones\Moneda;
use Illuminate\Validation\Rule;

class StoreProductoRequest extends AgentFormRequest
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
            'moneda_id' => [
                'required_without:buscar_moneda',
                'nullable',
                Rule::exists(Moneda::class, 'id'),
            ],
            'buscar_moneda' => ['required_without:moneda_id', 'nullable', 'string'],
            'descuento' => ['required', 'integer'],
            'marca' => ['required', 'string'],
            'capacidad' => ['required', 'numeric'],
            'categoria_id' => [
                'required_without:buscar_categoria',
                'nullable',
                Rule::exists(Categoria::class, 'id'),
            ],
            'buscar_categoria' => ['required_without:categoria_id', 'nullable', 'string'],
            'consumo_bimestral' => ['required', 'numeric'],
            'orden' => ['required', 'numeric'],
        ];
    }
}
