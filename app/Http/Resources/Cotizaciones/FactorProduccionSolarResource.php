<?php

namespace App\Http\Resources\Cotizaciones;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Transforma un factor de producción solar para DataTables/JSON.
 *
 * Expone id, nombre del factor y su valor numérico.
 */
class FactorProduccionSolarResource extends JsonResource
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
            'factor' => $this->factor ?? '',
            'valor' => $this->valor,
        ];
    }
}
