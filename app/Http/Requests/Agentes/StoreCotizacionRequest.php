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
            'cliente_id' => [
                'required_without_all:buscar_cliente_nombre,buscar_cliente_correo,buscar_cliente_telefono',
                'nullable',
                Rule::exists(Cliente::class, 'id'),
            ],
            'buscar_cliente_nombre' => ['required_without_all:cliente_id,buscar_cliente_correo,buscar_cliente_telefono', 'nullable', 'string'],
            'buscar_cliente_correo' => ['sometimes', 'nullable', 'string'],
            'buscar_cliente_telefono' => ['sometimes', 'nullable', 'string'],
            'telefono' => ['required', 'string'],
            'correo' => ['nullable', 'email'],
            'direccion' => ['required', 'string'],
            'numero_servicio' => ['required', 'string', Rule::unique(Cotizacion::class, 'numero_servicio')],
            'tarifa_id' => [
                'required_without:buscar_tarifa',
                'nullable',
                Rule::exists(Tarifa::class, 'id'),
            ],
            'buscar_tarifa' => ['required_without:tarifa_id', 'nullable', 'string'],
            'recibo_id' => ['required', 'in:1,2'],
            'consumo' => ['required', 'array', 'min:1'],
            'consumo.*' => ['required', 'numeric', 'min:0'],
        ];
    }
}
