<?php

namespace App\Services\Azure;

use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Administra conversaciones persistentes en Azure AI.
 *
 * Crea conversaciones vía el endpoint /conversations derivado de /responses.
 */
class AzureConversationService
{
    /**
     * Inyecta el servicio de autenticación Azure.
     *
     * @param AzureAuthService $authService Servicio de tokens OAuth2.
     */
    public function __construct(
        protected AzureAuthService $authService
    ) {}

    /**
     * Crea una conversación vacía en Azure.
     *
     * Presupone que AZURE_AGENT_ENDPOINT termina en /responses sin query string.
     *
     * @return array<string, mixed> Payload JSON de Azure (incluye id).
     *
     * @throws RuntimeException Si falta endpoint, falla HTTP o no hay id.
     */
    public function create(): array
    {
        $endpoint = $this->resolveConversationsEndpoint();
        $apiVersion = config('services.azure.api_version', 'v1');
        $token = $this->authService->getAccessToken();

        try {
            $response = Http::withToken($token)
                ->acceptJson()
                ->asJson()
                ->timeout(30)
                ->withQueryParameters([
                    'api-version' => $apiVersion,
                ])
                ->post($endpoint, [
                    'items' => [],
                ]);

            $response->throw();
        } catch (RequestException $exception) {
            throw new RuntimeException(
                'No se pudo crear la conversación en Azure: ' . $exception->getMessage(),
                previous: $exception
            );
        }

        $json = $response->json();

        if (!is_array($json) || empty($json['id'])) {
            throw new RuntimeException(
                'Azure no devolvió un ID de conversación.'
            );
        }

        return $json;
    }

    /**
     * Deriva el endpoint /conversations desde el endpoint /responses.
     *
     * @return string URL del endpoint de conversaciones.
     *
     * @throws RuntimeException Si el endpoint base no está configurado o no termina en /responses.
     */
    protected function resolveConversationsEndpoint(): string
    {
        $endpoint = rtrim((string) config('services.azure.agent_endpoint'), '/');

        if ($endpoint === '') {
            throw new RuntimeException(
                'El endpoint del agente Azure no está configurado'
            );
        }

        $conversationsEndpoint = preg_replace(
            '#/responses$#',
            '/conversations',
            $endpoint
        );

        if ($conversationsEndpoint === $endpoint) {
            throw new RuntimeException(
                'AZURE_AGENT_ENDPOINT debe terminar en /responses para derivar /conversations'
            );
        }

        return $conversationsEndpoint;
    }
}
