<?php

namespace App\Http\Resources\Cotizaciones;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TarifaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'tarifa' => $this->tarifa ?? '',
            'costo' => '$' . (number_format($this->costo, 2)) ?? 0,
            'pago_bimestral' => '$' . (number_format($this->pago_bimestral, 2)) ?? 0,
            'pago_anual' => '$' . (number_format($this->pago_anual, 2)) ?? 0,
            'tipo' => $this->tipoTarifa->tipo_tarifa ?? '',
            'es_informacion_dac' => $this->aplica_informacion_dac ?? '',
            'es_residencial' => $this->tipo_tarifa_id == 1 ? true : false,
            'es_empresarial' => $this->tipo_tarifa_id == 2 ? true : false,
            'configuracion_pdf' => $this->tipo_tarifa_id == 1 ? $this->tarifaResidencialConfiguracion->id : $this->tarifaEmpresarialConfigurcion->id
        ];
    }
}
