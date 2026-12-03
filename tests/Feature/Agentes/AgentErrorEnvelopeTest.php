<?php

namespace Tests\Feature\Agentes;

use App\Exceptions\Agentes\AgentApiErrorResponse;
use App\Models\Cotizaciones\Cliente;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Tests\TestCase;

/**
 * El API de agentes explica un id inexistente en lugar del 404 genérico de Laravel.
 */
class AgentErrorEnvelopeTest extends TestCase
{
    public function test_ruta_inexistente_del_agente_explica_que_no_hay_registro(): void
    {
        $response = $this->getJson('/api/v1/agent/ruta-inexistente');

        $response->assertNotFound()
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'No se encontró un registro con esas características.');
    }

    public function test_cliente_inexistente_nombra_el_id(): void
    {
        $request = Request::create('/api/v1/agent/clientes/1', 'GET');
        $exception = (new ModelNotFoundException())->setModel(Cliente::class, [1]);

        $response = app(AgentApiErrorResponse::class)->toResponse($request, $exception);
        $payload = $response->getData(true);

        $this->assertSame(404, $response->getStatusCode());
        $this->assertFalse($payload['success']);
        $this->assertSame(
            'No se encontró un cliente con esas características (id 1).',
            $payload['message']
        );
    }
}
