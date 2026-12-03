<?php

namespace Tests\Feature\Agentes;

use Tests\TestCase;

/**
 * Smoke del endpoint de salud del API de agentes.
 */
class AgentHealthTest extends TestCase
{
    public function test_health_devuelve_envelope_success(): void
    {
        $response = $this->getJson('/api/v1/agent/health');

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.service', 'NexaEnergi')
            ->assertJsonPath('data.status', 'online');
    }
}
