<?php

namespace App\Http\Controllers\Agentes\Concerns;

use Illuminate\Http\JsonResponse;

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
}
