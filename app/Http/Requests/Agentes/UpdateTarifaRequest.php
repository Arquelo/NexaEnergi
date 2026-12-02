<?php

namespace App\Http\Requests\Agentes;

use App\Models\Cotizaciones\Tarifa;
use Illuminate\Validation\Rule;

class UpdateTarifaRequest extends AgentFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var Tarifa|null $tarifa */
        $tarifa = $this->route('tarifa');
        $hasRouteModel = $tarifa instanceof Tarifa;

        $tarifaRules = ['sometimes', 'required', 'string'];
        if ($hasRouteModel) {
            $tarifaRules[] = Rule::unique(Tarifa::class, 'tarifa')->ignore($tarifa->id);
        } elseif ($this->filled('id')) {
            $tarifaRules[] = Rule::unique(Tarifa::class, 'tarifa')->ignore($this->input('id'));
        }

        return [
            'buscar_tarifa' => [$hasRouteModel ? 'sometimes' : 'required_without:id', 'nullable', 'string'],
            'id' => [$hasRouteModel ? 'sometimes' : 'required_without:buscar_tarifa', 'nullable', 'integer'],
            'tarifa' => $tarifaRules,
            'costo' => ['sometimes', 'required', 'numeric'],
            'pago_anual' => ['sometimes', 'required', 'numeric'],
            'pago_bimestral' => ['sometimes', 'required', 'numeric'],
        ];
    }
}
