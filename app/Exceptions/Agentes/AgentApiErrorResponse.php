<?php

namespace App\Exceptions\Agentes;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

/**
 * Convierte excepciones del API /api/v1/agent en el sobre que el modelo puede leer.
 */
class AgentApiErrorResponse
{
    /** @var array<string, string> */
    private const MODEL_LABELS = [
        'Cliente' => 'cliente',
        'Producto' => 'producto',
        'Tarifa' => 'tarifa',
        'Servicio' => 'servicio',
        'Cotizacion' => 'cotización',
        'CotizacionProducto' => 'producto de la cotización',
        'CotizacionServicio' => 'servicio de la cotización',
    ];

    public function matches(Request $request): bool
    {
        return $request->is('api/v1/agent') || $request->is('api/v1/agent/*');
    }

    public function toResponse(Request $request, Throwable $e): ?JsonResponse
    {
        if (!$this->matches($request)) {
            return null;
        }

        if ($e instanceof HttpResponseException) {
            return $e->getResponse();
        }

        [$status, $message, $errors] = $this->describe($e);

        Log::channel('agentes')->error('agent.exception', [
            'resultado' => 'error',
            'http_status' => $status,
            'request' => [
                'method' => $request->method(),
                'path' => '/'.$request->path(),
            ],
            'response' => [
                'message' => $message,
                'errors' => $errors,
            ],
        ]);

        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => $errors,
        ], $status);
    }

    /**
     * @return array{0: int, 1: string, 2: mixed}
     */
    private function describe(Throwable $e): array
    {
        $notFound = $this->modelNotFound($e);
        if ($notFound instanceof ModelNotFoundException) {
            return [404, $this->notFoundMessage($notFound), null];
        }

        if ($e instanceof NotFoundHttpException) {
            return [404, $this->notFoundMessage($e), null];
        }

        if ($e instanceof ValidationException) {
            return [422, 'Error de validación', $e->errors()];
        }

        if ($e instanceof AuthenticationException) {
            return [401, 'La solicitud al sistema no está autenticada.', null];
        }

        if ($e instanceof AuthorizationException) {
            return [403, 'No tienes permiso para realizar esta operación.', null];
        }

        if ($e instanceof QueryException) {
            return [500, 'No se pudo consultar la base de datos.', ['tipo' => 'base_de_datos']];
        }

        if ($e instanceof HttpExceptionInterface) {
            return $this->describeHttp($e);
        }

        $detail = $this->safeDetail($e->getMessage());
        if ($detail !== null) {
            return [500, $detail, null];
        }

        return [500, 'No se pudo completar la operación.', null];
    }

    /**
     * @return array{0: int, 1: string, 2: mixed}
     */
    private function describeHttp(HttpExceptionInterface $e): array
    {
        $status = $e->getStatusCode();

        $fallback = match ($status) {
            401 => 'La solicitud al sistema no está autenticada.',
            403 => 'No tienes permiso para realizar esta operación.',
            404 => 'No se encontró un registro con esas características.',
            405 => 'Esa operación no está disponible.',
            409 => 'La operación entra en conflicto con el estado actual.',
            422 => 'Error de validación.',
            429 => 'Demasiadas solicitudes. Espera un momento antes de reintentar.',
            default => $status >= 500
                ? 'No se pudo completar la operación en el sistema.'
                : 'No se pudo completar la operación.',
        };

        return [$status, $this->preferCustomMessage($e->getMessage(), $fallback), null];
    }

    private function modelNotFound(Throwable $e): ?ModelNotFoundException
    {
        if ($e instanceof ModelNotFoundException) {
            return $e;
        }

        $previous = $e->getPrevious();
        if ($previous instanceof ModelNotFoundException) {
            return $previous;
        }

        return null;
    }

    private function notFoundMessage(Throwable $e): string
    {
        $modelNotFound = $this->modelNotFound($e);
        if (!$modelNotFound instanceof ModelNotFoundException) {
            return $this->preferCustomMessage(
                $e->getMessage(),
                'No se encontró un registro con esas características.'
            );
        }

        $label = self::MODEL_LABELS[class_basename($modelNotFound->getModel())] ?? 'registro';
        $ids = array_values(array_filter(
            array_map(static fn ($id) => trim((string) $id), (array) $modelNotFound->getIds()),
            static fn (string $id) => $id !== ''
        ));
        $idPart = $ids === [] ? '' : ' (id '.implode(', ', $ids).')';

        return "No se encontró un {$label} con esas características{$idPart}.";
    }

    private function preferCustomMessage(string $message, string $fallback): string
    {
        $detail = $this->safeDetail($message);

        return $detail ?? $fallback;
    }

    private function safeDetail(string $message): ?string
    {
        $message = trim(strtok($message, "\n") ?: '');
        if ($message === '' || $this->isFrameworkMessage($message)) {
            return null;
        }

        if (strlen($message) > 280) {
            return substr($message, 0, 277).'...';
        }

        return $message;
    }

    private function isFrameworkMessage(string $message): bool
    {
        return str_contains($message, 'No query results for model')
            || str_contains($message, 'SQLSTATE')
            || str_contains($message, 'SQL:')
            || str_starts_with($message, 'The route ')
            || str_starts_with($message, 'The GET method')
            || str_starts_with($message, 'The POST method')
            || str_starts_with($message, 'The PUT method')
            || str_starts_with($message, 'The PATCH method')
            || str_starts_with($message, 'The DELETE method')
            || str_contains($message, 'could not be found');
    }
}
