<?php

namespace App\Http\Resources\Azure;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Transforma una conversación IA para listados de historial.
 *
 * Usos: AgentController@conversaciones
 */
class ConversacionResource extends JsonResource
{
    /**
     * Convierte el recurso a array.
     *
     * @param Request $request Petición actual (contexto de serialización).
     * @return array<string, mixed> Payload del historial.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'titulo' => $this->titulo ?: 'Conversación sin título',
            'estado' => $this->estado,
            'ultimo_mensaje_at' => optional($this->ultimo_mensaje_at)?->toIso8601String(),
            'created_at' => optional($this->created_at)?->toIso8601String(),
        ];
    }
}
