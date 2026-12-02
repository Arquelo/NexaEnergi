<?php

namespace App\Services\Azure;

use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Obtiene tokens de acceso para Azure AI.
 *
 * Autentica vía client credentials (OAuth2) contra Microsoft Entra ID.
 */
class AzureAuthService
{
    /**
     * Solicita un access token con client credentials.
     *
     * Usa tenant, client_id, client_secret y scope definidos en config/services.php.
     *
     * @return string Access token Bearer para llamadas a Azure AI.
     *
     * @throws RuntimeException Si faltan credenciales o la petición falla.
     */
    public function getAccessToken(): string
    {
        $tenantId = config('services.azure.tenant_id');
        $clientId = config('services.azure.client_id');
        $clientSecret = config('services.azure.client_secret');
        $scope = config('services.azure.scope');

        if (!$tenantId || !$clientId || !$clientSecret || !$scope) {
            throw new RuntimeException(
                'La configuración de Azure Auth está incompleta'
            );
        }

        $url = "https://login.microsoftonline.com/{$tenantId}/oauth2/v2.0/token";

        try {
            $response = Http::asForm()
                ->timeout(30)
                ->post($url, [
                    'client_id' => $clientId,
                    'client_secret' => $clientSecret,
                    'grant_type' => 'client_credentials',
                    'scope' => $scope,
                ]);

            $response->throw();
        } catch (RequestException $exception) {
            throw new RuntimeException(
                'No se pudo autenticar contra Azure: ' . $exception->getMessage(),
                previous: $exception
            );
        }

        $token = $response->json('access_token');

        if (!is_string($token) || $token === '') {
            throw new RuntimeException(
                'Azure Auth no devolvió un access token válido'
            );
        }

        return $token;
    }
}
