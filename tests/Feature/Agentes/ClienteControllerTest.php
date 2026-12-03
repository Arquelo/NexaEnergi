<?php

namespace Tests\Feature\Agentes;

use App\Services\Cotizaciones\ClienteService;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Mockery\MockInterface;
use Tests\TestCase;

/**
 * Pruebas del ClienteController expuesto al agente (/api/v1/agent/clientes).
 */
class ClienteControllerTest extends TestCase
{
    public function test_listar_clientes_devuelve_success_con_lista_vacia(): void
    {
        $this->mock(ClienteService::class, function (MockInterface $mock) {
            $mock->shouldReceive('buscarParaAgente')
                ->once()
                ->andReturn(new EloquentCollection([]));
        });

        $response = $this->getJson('/api/v1/agent/clientes');

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'OK')
            ->assertJsonStructure(['success', 'message', 'data']);
    }

    public function test_crear_cliente_sin_campos_devuelve_error_validacion(): void
    {
        $response = $this->postJson('/api/v1/agent/clientes', []);

        $response->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Error de validación')
            ->assertJsonStructure([
                'success',
                'message',
                'errors' => [
                    'nombre',
                    'telefono',
                    'descuento',
                    'fecha_expiracion',
                ],
            ]);
    }
}
