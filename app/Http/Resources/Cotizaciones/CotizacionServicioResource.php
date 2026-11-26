<?php

namespace App\Http\Resources\Cotizaciones;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Transforma un servicio cotizado para DataTables/JSON.
 *
 * Expone el id del pivote y los datos del servicio del catálogo.
 */
class CotizacionServicioResource extends JsonResource
{
    /**
     * Convierte el recurso al arreglo de respuesta.
     *
     * Usos: CotizacionServicioController@index.
     *
     * @param Request $request Petición HTTP actual.
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'servicio_id' => $this->servicio_id,
            'orden' => $this->servicio->orden ?? 0,
            'servicio' => $this->servicio->servicio ?? '',
            'descripcion' => $this->servicio->descripcion ?? '',
        ];
    }
}
