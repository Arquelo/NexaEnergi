<?php

namespace App\Http\Resources\Azure;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Transforma una ejecución de herramienta para el chat / historial.
 *
 * Usos: MensajeResource, AgentController@chat
 */
class EjecucionHerramientaResource extends JsonResource
{
    /**
     * Convierte el recurso a array.
     *
     * @param Request $request Petición actual (contexto de serialización).
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'llamada_herramienta_id' => $this->llamada_herramienta_id,
            'nombre_herramienta' => $this->nombre_herramienta,
            'label' => $this->label,
            'estado' => $this->estado ?? 'desconocido',
        ];
    }
}
