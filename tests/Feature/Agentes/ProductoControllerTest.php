<?php

namespace Tests\Feature\Agentes;

use App\Services\Cotizaciones\ProductoService;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Mockery\MockInterface;
use Tests\TestCase;

/**
 * Pruebas del ProductoController expuesto al agente (/api/v1/agent/productos).
 */
class ProductoControllerTest extends TestCase
{
    public function test_listar_productos_devuelve_success_con_lista_vacia(): void
    {
        $this->mock(ProductoService::class, function (MockInterface $mock) {
            $mock->shouldReceive('buscarParaAgente')
                ->once()
                ->andReturn(new EloquentCollection([]));
        });

        $response = $this->getJson('/api/v1/agent/productos');

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'OK')
            ->assertJsonStructure(['success', 'message', 'data']);
    }

    public function test_crear_producto_sin_campos_devuelve_error_validacion(): void
    {
        $response = $this->postJson('/api/v1/agent/productos', []);

        $response->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Error de validación')
            ->assertJsonStructure(['success', 'message', 'errors']);
    }
}
