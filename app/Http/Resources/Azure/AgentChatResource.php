<?php

namespace App\Http\Resources\Azure;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Transforma la respuesta normalizada del agente Azure a JSON de chat.
 *
 * Usos: AgentController@chat
 */
class AgentChatResource extends JsonResource
{
    /**
     * Convierte el recurso a array.
     *
     * @param Request $request Petición actual (contexto de serialización).
     * @return array<string, mixed> Payload expuesto al cliente del chat.
     */
    public function toArray(Request $request): array
    {
        $herramientas = collect($this['herramientas'] ?? [])
            ->map(fn ($tool) => [
                'llamada_herramienta_id' => $tool['llamada_herramienta_id'] ?? null,
                'nombre_herramienta' => $tool['nombre_herramienta'] ?? null,
                'label' => $tool['label'] ?? 'Ejecutar herramienta',
                'estado' => $tool['estado'] ?? 'desconocido',
            ])
            ->values()
            ->all();

        return [
            'conversacion_id' => $this['conversacion_id'] ?? null,
            'response_id' => $this['response_id'] ?? null,
            'status' => $this['status'] ?? 'unknown',
            'message' => $this['message'] ?? '',
            'model' => $this['model'] ?? null,
            'usage' => [
                'input_tokens' => data_get($this->resource, 'usage.input_tokens'),
                'output_tokens' => data_get($this->resource, 'usage.output_tokens'),
                'total_tokens' => data_get($this->resource, 'usage.total_tokens'),
            ],
            'herramientas' => $herramientas,
        ];
    }
}
