<?php

namespace App\Http\Requests\Agentes;

use App\Models\Cotizaciones\Cliente;
use Illuminate\Validation\Rule;

class UpdateClienteRequest extends AgentFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var Cliente $cliente */
        $cliente = $this->route('cliente');

        return [
            'nombre' => ['required', 'string'],
            'telefono' => ['required', 'string', Rule::unique(Cliente::class, 'telefono')->ignore($cliente->id)],
            'correo' => ['nullable', 'string'],
            'servicio_cfe' => ['nullable', 'string'],
            'descuento' => ['required', 'numeric', 'in:0,1'],
            'fecha_expiracion' => ['required', 'date'],
        ];
    }
}
