<?php

namespace App\Http\Resources\Azure;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Transforma un mensaje IA para el historial del chat.
 *
 * Usos: AgentController@mostrarConversacion
 */
class MensajeResource extends JsonResource
{
    /**
     * Convierte el recurso a array.
     *
     * @param Request $request Petición actual (contexto de serialización).
     * @return array<string, mixed> Payload del mensaje.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'rol' => $this->rol ?? '',
            'contenido' => $this->contenido ?? '',
            'estado' => $this->estado ?? '',
            'created_at' => optional($this->created_at)?->toIso8601String(),
            'herramientas' => EjecucionHerramientaResource::collection(
                $this->whenLoaded('ejecucionesHerramientas')
            ),
        ];
    }
}
