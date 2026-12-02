<?php

namespace App\Http\Requests\Agentes;

use App\Models\Cotizaciones\Producto;
use Illuminate\Validation\Rule;

class RegistrarProductoCotizacionRequest extends AgentFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'producto_id' => [
                'required_without:buscar_producto',
                'nullable',
                Rule::exists(Producto::class, 'id'),
            ],
            'buscar_producto' => ['required_without:producto_id', 'nullable', 'string'],
            'buscar_marca' => ['sometimes', 'nullable', 'string'],
        ];
    }
}
