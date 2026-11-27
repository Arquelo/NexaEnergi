<?php

namespace App\Http\Resources\Agentes;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TarifaResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'tarifa' => $this->tarifa,
            'costo' => (float) $this->costo,
            'pago_anual' => (float) $this->pago_anual,
            'pago_bimestral' => (float) $this->pago_bimestral,
            'tipo_tarifa_id' => $this->tipo_tarifa_id,
            'tipo_tarifa' => $this->tipoTarifa?->tipo_tarifa,
            'aplica_informacion_dac' => (bool) $this->aplica_informacion_dac,
            'es_residencial' => (int) $this->tipo_tarifa_id === 1,
            'es_empresarial' => (int) $this->tipo_tarifa_id === 2,
        ];
    }
}
