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
            'producto_id' => ['required', Rule::exists(Producto::class, 'id')],
        ];
    }
}
