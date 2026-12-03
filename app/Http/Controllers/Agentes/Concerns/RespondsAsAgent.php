<?php

namespace App\Http\Controllers\Agentes\Concerns;

use App\Exceptions\Agentes\AgentMatchNotFoundException;
use App\Exceptions\Agentes\AmbiguousAgentMatchException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Respuestas JSON uniformes para el API consumido por agentes.
 *
 * Cada éxito/error se escribe en el canal `agentes` (storage/logs/agentes-*.log).
 */
trait RespondsAsAgent
{
    protected function agentSuccess(
        mixed $data = null,
        string $message = 'OK',
        int $status = 200,
        mixed $requestDto = null
    ): JsonResponse {
        $this->logAgentIo(
            $this->resolveAgentCaller(),
            $requestDto,
            [
                'message' => $message,
                'data' => $this->resolveAgentData($data),
            ],
            'exito',
            $status
        );

        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $status);
    }

    protected function agentError(
        string $message,
        mixed $errors = null,
        int $status = 400,
        mixed $requestDto = null
    ): JsonResponse {
        $this->logAgentIo(
            $this->resolveAgentCaller(),
            $requestDto,
            [
                'message' => $message,
                'errors' => $errors,
            ],
            'error',
            $status
        );

        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => $errors,
        ], $status);
    }

    /**
     * Registra DTO de entrada y salida del endpoint de agentes.
     *
     * @param  'exito'|'error'  $resultado
     */
    protected function logAgentIo(
        string $action,
        mixed $requestDto,
        mixed $responseData,
        string $resultado = 'exito',
        ?int $httpStatus = null
    ): void {
        $level = $resultado === 'error' ? 'error' : 'info';

        Log::channel('agentes')->{$level}($action, [
            'resultado' => $resultado,
            'http_status' => $httpStatus,
            'request' => $requestDto,
            'response' => $this->resolveAgentData($responseData),
        ]);
    }

    protected function resolveAgentData(mixed $data): mixed
    {
        if ($data instanceof JsonResource) {
            return $data->resolve();
        }

        return $data;
    }

    protected function agentExceptionResponse(Throwable $e, mixed $requestDto = null): ?JsonResponse
    {
        if ($e instanceof AmbiguousAgentMatchException) {
            return $this->agentError($e->getMessage(), $e->toErrorPayload(), 400, $requestDto);
        }

        if ($e instanceof AgentMatchNotFoundException) {
            return $this->agentError($e->getMessage(), null, 404, $requestDto);
        }

        return null;
    }

    /**
     * Caller útil para el log (Controller@metodo).
     */
    protected function resolveAgentCaller(): string
    {
        $skip = [
            'resolveAgentCaller',
            'logAgentIo',
            'agentSuccess',
            'agentError',
            'agentExceptionResponse',
            'resolveAgentData',
        ];

        foreach (debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 12) as $frame) {
            $function = $frame['function'] ?? '';
            if (in_array($function, $skip, true)) {
                continue;
            }

            if (!empty($frame['class'])) {
                return $frame['class'] . '@' . $function;
            }
        }

        return static::class;
    }
}
