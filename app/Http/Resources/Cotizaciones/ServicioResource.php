<?php

namespace App\Http\Resources\Cotizaciones;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Transforma un servicio del catálogo para DataTables/JSON.
 *
 * Expone datos base y URL de imagen cuando existe archivo asociado.
 */
class ServicioResource extends JsonResource
{
    /**
     * Convierte el recurso al arreglo de respuesta.
     *
     * Usos: CatServicioController@index.
     *
     * @param Request $request Petición HTTP actual.
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'servicio' => $this->servicio ?? '',
            'descripcion' => $this->descripcion ?? '',
            'orden' => $this->orden ?? 0,
            'imagen' => $this->imagen ?? '',
            'imagen_url' => $this->imagen
                ? route('cot_cat_servicios.imagen', $this->id)
                : '',
        ];
    }
}
