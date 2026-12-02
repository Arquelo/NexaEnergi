<?php

namespace App\Services\Azure;

use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Orquesta el chat con el agente Azure AI.
 *
 * Autentica, envía el mensaje del usuario y normaliza la respuesta
 * con AzureResponseService.
 */
class AzureAgentService
{
    /**
     * Inyecta autenticación y normalización de respuestas Azure.
     *
     * @param AzureAuthService $authService Servicio de tokens OAuth2.
     * @param AzureResponseService $responseService Normalizador de respuestas.
     */
    public function __construct(
        protected AzureAuthService $authService,
        protected AzureResponseService $responseService
    ) {}

    /**
     * Envía un mensaje al agente y devuelve la respuesta normalizada.
     *
     * Prioriza conversationId de Azure; previousResponseId queda como fallback.
     *
     * @param string $message Texto del usuario.
     * @param string|null $conversationId Id de conversación Azure.
     * @param string|null $previousResponseId Id de respuesta anterior (fallback).
     * @return array<string, mixed> Respuesta normalizada del agente.
     *
     * @throws RuntimeException Si falla la configuración, HTTP o el agente.
     */
    public function chat(
        string $message,
        ?string $conversationId = null,
        ?string $previousResponseId = null
    ): array {
        $raw = $this->sendMessage($message, $conversationId, $previousResponseId);
        $normalized = $this->responseService->normalize($raw);

        if (!$normalized['success']) {
            $detail = is_array($normalized['error'])
                ? ($normalized['error']['message'] ?? json_encode($normalized['error']))
                : ($normalized['error'] ?? $normalized['status']);

            throw new RuntimeException(
                'El agente no completó la respuesta: ' . $detail
            );
        }

        return $normalized;
    }

    /**
     * Llama al endpoint del agente Azure con el mensaje del usuario.
     *
     * @param string $message Texto del usuario.
     * @param string|null $conversationId Id de conversación Azure.
     * @param string|null $previousResponseId Id de respuesta anterior (fallback).
     * @return array<string, mixed> Payload JSON crudo de Azure.
     *
     * @throws RuntimeException Si falta endpoint/token o la petición falla.
     */
    public function sendMessage(
        string $message,
        ?string $conversationId = null,
        ?string $previousResponseId = null
    ): array {
        $endpoint = config('services.azure.agent_endpoint');
        $apiVersion = config('services.azure.api_version', 'v1');

        if (!$endpoint) {
            throw new RuntimeException(
                'El endpoint del agente Azure no está configurado'
            );
        }

        $token = $this->authService->getAccessToken();

        $payload = [
            'input' => [
                [
                    'role' => 'user',
                    'content' => $message,
                ],
            ],
        ];

        if ($conversationId !== null && $conversationId !== '') {
            $payload['conversation'] = $conversationId;
        } elseif ($previousResponseId !== null && $previousResponseId !== '') {
            $payload['previous_response_id'] = $previousResponseId;
        }

        try {
            $response = Http::withToken($token)
                ->acceptJson()
                ->asJson()
                ->timeout(120)
                ->withQueryParameters([
                    'api-version' => $apiVersion,
                ])
                ->post($endpoint, $payload);

            $response->throw();
        } catch (RequestException $exception) {
            throw new RuntimeException(
                'Error al comunicarse con el agente Azure: ' . $exception->getMessage(),
                previous: $exception
            );
        }

        $json = $response->json();

        if (!is_array($json)) {
            throw new RuntimeException(
                'La respuesta del agente Azure no es un JSON válido'
            );
        }

        return $json;
    }
}
