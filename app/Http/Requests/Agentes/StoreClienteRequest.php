<?php

namespace App\Http\Requests\Agentes;

use App\Models\Cotizaciones\Cliente;
use Illuminate\Validation\Rule;

class StoreClienteRequest extends AgentFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string'],
            'telefono' => ['required', 'string', Rule::unique(Cliente::class, 'telefono')],
            'correo' => ['nullable', 'string'],
            'servicio_cfe' => ['nullable', 'string'],
            'descuento' => ['required', 'numeric', 'in:0,1'],
            'fecha_expiracion' => ['required', 'date'],
        ];
    }
}
