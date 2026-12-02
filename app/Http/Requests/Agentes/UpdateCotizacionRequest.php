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
        /** @var Cotizacion|null $cotizacion */
        $cotizacion = $this->route('cotizacion');
        $hasRouteModel = $cotizacion instanceof Cotizacion;

        $numeroRules = ['sometimes', 'string'];
        if ($hasRouteModel) {
            $numeroRules[] = Rule::unique(Cotizacion::class, 'numero_servicio')->ignore($cotizacion->id);
        } elseif ($this->filled('id')) {
            $numeroRules[] = Rule::unique(Cotizacion::class, 'numero_servicio')->ignore($this->input('id'));
        }

        return [
            'buscar_numero_servicio' => [$hasRouteModel ? 'sometimes' : 'required_without_all:id,cliente_id', 'nullable', 'string'],
            'id' => [$hasRouteModel ? 'sometimes' : 'required_without_all:buscar_numero_servicio,cliente_id', 'nullable', 'integer'],
            'cliente_id' => ['sometimes', Rule::exists(Cliente::class, 'id')],
            'telefono' => ['sometimes', 'string'],
            'correo' => ['nullable', 'email'],
            'direccion' => ['sometimes', 'string'],
            'numero_servicio' => $numeroRules,
            'tarifa_id' => ['sometimes', Rule::exists(Tarifa::class, 'id')],
            'recibo_id' => ['sometimes', 'in:1,2'],
            'consumo' => ['sometimes', 'array', 'min:1'],
            'consumo.*' => ['required', 'numeric', 'min:0'],
        ];
    }
}
