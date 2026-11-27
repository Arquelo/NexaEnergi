<?php

namespace App\Http\Requests\Agentes;

use App\Models\Cotizaciones\Cliente;
use App\Models\Cotizaciones\Cotizacion;
use App\Models\Cotizaciones\Tarifa;
use Illuminate\Validation\Rule;

class StoreCotizacionRequest extends AgentFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'cliente_id' => ['required', Rule::exists(Cliente::class, 'id')],
            'telefono' => ['required', 'string'],
            'correo' => ['nullable', 'email'],
            'direccion' => ['required', 'string'],
            'numero_servicio' => ['required', 'string', Rule::unique(Cotizacion::class, 'numero_servicio')],
            'tarifa_id' => ['required', Rule::exists(Tarifa::class, 'id')],
            'recibo_id' => ['required', 'in:1,2'],
            'consumo' => ['required', 'array', 'min:1'],
            'consumo.*' => ['required', 'numeric', 'min:0'],
        ];
    }
}
