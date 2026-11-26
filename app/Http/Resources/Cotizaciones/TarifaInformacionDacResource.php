<?php

namespace App\Http\Resources\Cotizaciones;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Transforma un registro de información DAC para DataTables/JSON.
 *
 * Expone región y cargos usados en el catálogo de tarifas.
 */
class TarifaInformacionDacResource extends JsonResource
{
    /**
     * Convierte el recurso al arreglo de respuesta.
     *
     * @param Request $request Petición HTTP actual.
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'tarifa_id' => $this->tarifa_id,
            'region' => $this->region ?? '',
            'cargo_mensual' => $this->cargo_mensual,
            'cargo_energia' => $this->cargo_energia,
        ];
    }
}
