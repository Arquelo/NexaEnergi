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
        /** @var Cliente|null $cliente */
        $cliente = $this->route('cliente');
        $hasRouteModel = $cliente instanceof Cliente;

        $telefonoRules = ['sometimes', 'required', 'string'];
        if ($hasRouteModel) {
            $telefonoRules[] = Rule::unique(Cliente::class, 'telefono')->ignore($cliente->id);
        } elseif ($this->filled('id')) {
            $telefonoRules[] = Rule::unique(Cliente::class, 'telefono')->ignore($this->input('id'));
        }

        return [
            'buscar_nombre' => [$hasRouteModel ? 'sometimes' : 'required_without_all:buscar_correo,buscar_telefono,buscar_servicio_cfe,id', 'nullable', 'string'],
            'buscar_correo' => ['sometimes', 'nullable', 'string'],
            'buscar_telefono' => ['sometimes', 'nullable', 'string'],
            'buscar_servicio_cfe' => ['sometimes', 'nullable', 'string'],
            'id' => [$hasRouteModel ? 'sometimes' : 'required_without_all:buscar_nombre,buscar_correo,buscar_telefono,buscar_servicio_cfe', 'nullable', 'integer'],
            'nombre' => ['sometimes', 'required', 'string'],
            'telefono' => $telefonoRules,
            'correo' => ['sometimes', 'nullable', 'string'],
            'servicio_cfe' => ['sometimes', 'nullable', 'string'],
            'descuento' => ['sometimes', 'required', 'numeric', 'in:0,1'],
            'fecha_expiracion' => ['sometimes', 'required', 'date'],
        ];
    }
}
