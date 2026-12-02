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
 */
trait RespondsAsAgent
{
    protected function agentSuccess(mixed $data = null, string $message = 'OK', int $status = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $status);
    }

    protected function agentError(string $message, mixed $errors = null, int $status = 400): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => $errors,
        ], $status);
    }

    /**
     * Registra DTO de entrada y arreglo de salida del endpoint de agentes.
     */
    protected function logAgentIo(string $action, mixed $requestDto, mixed $responseData): void
    {
        Log::channel('agentes')->info($action, [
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

    protected function agentExceptionResponse(Throwable $e): ?JsonResponse
    {
        if ($e instanceof AmbiguousAgentMatchException) {
            return $this->agentError($e->getMessage(), $e->toErrorPayload(), 400);
        }

        if ($e instanceof AgentMatchNotFoundException) {
            return $this->agentError($e->getMessage(), null, 404);
        }

        return null;
    }
}
