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
        /** @var Tarifa $tarifa */
        $tarifa = $this->route('tarifa');

        return [
            'tarifa' => ['required', 'string', Rule::unique(Tarifa::class, 'tarifa')->ignore($tarifa->id)],
            'costo' => ['required', 'numeric'],
            'pago_anual' => ['required', 'numeric'],
            'pago_bimestral' => ['required', 'numeric'],
        ];
    }
}
