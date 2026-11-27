<?php

namespace App\Http\Requests\Agentes;

use App\Models\Cotizaciones\Cliente;
use App\Models\Cotizaciones\Cotizacion;
use App\Models\Cotizaciones\Tarifa;
use Illuminate\Validation\Rule;

class UpdateCotizacionRequest extends AgentFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var Cotizacion $cotizacion */
        $cotizacion = $this->route('cotizacion');

        return [
            'cliente_id' => ['sometimes', Rule::exists(Cliente::class, 'id')],
            'telefono' => ['sometimes', 'string'],
            'correo' => ['nullable', 'email'],
            'direccion' => ['sometimes', 'string'],
            'numero_servicio' => [
                'sometimes',
                'string',
                Rule::unique(Cotizacion::class, 'numero_servicio')->ignore($cotizacion->id),
            ],
            'tarifa_id' => ['sometimes', Rule::exists(Tarifa::class, 'id')],
            'recibo_id' => ['sometimes', 'in:1,2'],
            'consumo' => ['sometimes', 'array', 'min:1'],
            'consumo.*' => ['required', 'numeric', 'min:0'],
        ];
    }
}
