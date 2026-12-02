<?php

namespace App\Services\Azure;

/**
 * Normaliza respuestas crudas del agente Azure AI.
 *
 * Extrae mensaje, estado, uso de tokens, errores y herramientas usadas.
 */
class AzureResponseService
{
    /**
     * Inyecta el extractor de herramientas.
     *
     * @param AzureToolService $toolService Extrae ejecuciones de tools del output.
     */
    public function __construct(
        protected AzureToolService $toolService
    ) {}

    /**
     * Transforma la respuesta de Azure a un arreglo de dominio.
     *
     * @param array<string, mixed> $response Payload JSON de Azure Responses.
     * @return array<string, mixed>
     */
    public function normalize(array $response): array
    {
        $status = $response['status'] ?? 'unknown';

        return [
            'success' => $status === 'completed',
            'response_id' => $response['id'] ?? null,
            'status' => $status,
            'message' => $this->extractMessage($response),
            'model' => $response['model'] ?? null,
            'usage' => [
                'input_tokens' => data_get($response, 'usage.input_tokens'),
                'output_tokens' => data_get($response, 'usage.output_tokens'),
                'total_tokens' => data_get($response, 'usage.total_tokens'),
            ],
            'herramientas' => $this->toolService->extract($response),
            'error' => $response['error'] ?? null,
        ];
    }

    /**
     * Concatena el texto generado por el asistente.
     *
     * @param array<string, mixed> $response Payload JSON de Azure Responses.
     * @return string Mensaje del asistente o cadena vacía.
     */
    protected function extractMessage(array $response): string
    {
        return collect($response['output'] ?? [])
            ->where('type', 'message')
            ->where('role', 'assistant')
            ->flatMap(fn ($item) => $item['content'] ?? [])
            ->where('type', 'output_text')
            ->pluck('text')
            ->implode("\n");
    }
}
