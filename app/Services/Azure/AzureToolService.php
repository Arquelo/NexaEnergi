<?php

namespace App\Services\Azure;

/**
 * Extrae y normaliza ejecuciones de herramientas desde respuestas Azure.
 *
 * Empareja llamadas (*_call) con sus salidas (*_call_output) y resuelve
 * etiquetas amigables desde config/agent.php.
 */
class AzureToolService
{
    /**
     * Tipos de ítems de llamada a herramienta en el output de Azure.
     *
     * @var list<string>
     */
    protected const CALL_TYPES = [
        'openapi_call',
        'function_call',
        'mcp_call',
        'azure_function_call',
        'web_search_call',
        'file_search_call',
        'code_interpreter_call',
        'computer_call',
    ];

    /**
     * Tipos de ítems de salida de herramienta en el output de Azure.
     *
     * @var list<string>
     */
    protected const OUTPUT_TYPES = [
        'openapi_call_output',
        'function_call_output',
        'mcp_call_output',
        'azure_function_call_output',
        'web_search_call_output',
        'file_search_call_output',
        'code_interpreter_call_output',
        'computer_call_output',
    ];

    /**
     * Extrae las herramientas usadas en una respuesta Azure.
     *
     * @param array<string, mixed> $response Payload JSON crudo de Azure Responses.
     * @return list<array<string, mixed>> Herramientas normalizadas.
     */
    public function extract(array $response): array
    {
        $items = collect($response['output'] ?? []);

        $outputs = $items
            ->filter(fn ($item) => in_array($item['type'] ?? '', self::OUTPUT_TYPES, true))
            ->keyBy(fn ($item) => $item['call_id'] ?? $item['id'] ?? uniqid('out_', true));

        return $items
            ->filter(fn ($item) => in_array($item['type'] ?? '', self::CALL_TYPES, true))
            ->map(function ($item) use ($outputs) {
                $callId = $item['call_id'] ?? $item['id'] ?? null;
                $output = ($callId && isset($outputs[$callId])) ? $outputs[$callId] : null;

                return $this->normalize(
                    is_array($item) ? $item : [],
                    is_array($output) ? $output : null
                );
            })
            ->values()
            ->all();
    }

    /**
     * Normaliza una llamada (y su output opcional) a shape de dominio.
     *
     * @param array<string, mixed> $item Ítem *_call de Azure.
     * @param array<string, mixed>|null $output Ítem *_call_output emparejado.
     * @return array<string, mixed>
     */
    protected function normalize(array $item, ?array $output = null): array
    {
        $rawName = (string) ($item['name'] ?? $item['type'] ?? 'herramienta');
        $toolName = $this->resolveToolKey($rawName);
        $mergedStatus = $output['status'] ?? $item['status'] ?? null;
        $error = $output['error'] ?? $item['error'] ?? null;

        return [
            'llamada_herramienta_id' => $item['call_id'] ?? $item['id'] ?? null,
            'nombre_herramienta' => $toolName,
            'nombre_raw' => $rawName,
            'label' => $this->getLabel($toolName, $rawName),
            'type' => $item['type'] ?? null,
            'estado' => $this->mapStatus($mergedStatus, $error, $item['type'] ?? null),
            'argumentos' => $this->sanitize($this->decodeValue($item['arguments'] ?? null)),
            'resultado' => $this->sanitize($this->decodeValue(
                $output['output'] ?? $item['output'] ?? null
            )),
            'duracion_ms' => null,
            'error' => $error,
        ];
    }

    /**
     * Resuelve la clave lógica de la tool (sin prefijo Azure).
     *
     * @param string $name Nombre crudo de Azure (ej. NexaEnergi_Tools_saludar_usuario).
     * @return string Clave para config/agent.php tools.
     */
    protected function resolveToolKey(string $name): string
    {
        $tools = config('agent.tools', []);

        if (isset($tools[$name])) {
            return $name;
        }

        $prefix = (string) config('agent.tool_prefix', 'NexaEnergi_Tools_');

        if ($prefix !== '' && str_starts_with($name, $prefix)) {
            $short = substr($name, strlen($prefix));

            if ($short !== '' && isset($tools[$short])) {
                return $short;
            }

            if ($short !== '') {
                return $short;
            }
        }

        return $name;
    }

    /**
     * Obtiene la etiqueta amigable de una herramienta.
     *
     * @param string $toolName Clave lógica.
     * @param string $rawName Nombre crudo (fallback visual).
     * @return string
     */
    protected function getLabel(string $toolName, string $rawName = ''): string
    {
        return config('agent.tools.' . $toolName)
            ?? ($rawName !== '' ? $rawName : 'Ejecutar herramienta');
    }

    /**
     * Mapea el status de Azure a estados en español del proyecto.
     *
     * @param mixed $status Status crudo de Azure.
     * @param mixed $error Error opcional.
     * @param string|null $type Tipo de ítem call.
     * @return string
     */
    protected function mapStatus(mixed $status, mixed $error, ?string $type): string
    {
        if (!empty($error)) {
            return 'fallido';
        }

        return match ($status) {
            'completed' => 'completado',
            'failed' => 'fallido',
            'incomplete' => 'incompleto',
            'in_progress' => 'procesando',
            'cancelled', 'canceled' => 'cancelado',
            default => $type === 'function_call' ? 'solicitado' : 'desconocido',
        };
    }

    /**
     * Decodifica JSON string a array/valor cuando aplica.
     *
     * @param mixed $value Valor crudo.
     * @return mixed
     */
    protected function decodeValue(mixed $value): mixed
    {
        if (!is_string($value)) {
            return $value;
        }

        $trimmed = trim($value);

        if ($trimmed === '') {
            return null;
        }

        $decoded = json_decode($trimmed, true);

        return json_last_error() === JSON_ERROR_NONE
            ? $decoded
            : $value;
    }

    /**
     * Redacta claves sensibles en argumentos/resultados.
     *
     * @param mixed $value Valor a sanitizar.
     * @return mixed
     */
    protected function sanitize(mixed $value): mixed
    {
        if (!is_array($value)) {
            return $value;
        }

        $sensitive = array_map(
            'strtolower',
            config('agent.sensitive_keys', [])
        );

        $clean = [];

        foreach ($value as $key => $item) {
            $keyLower = is_string($key) ? strtolower($key) : $key;

            if (is_string($keyLower) && in_array($keyLower, $sensitive, true)) {
                $clean[$key] = '[redactado]';
                continue;
            }

            $clean[$key] = is_array($item) ? $this->sanitize($item) : $item;
        }

        return $clean;
    }
}
