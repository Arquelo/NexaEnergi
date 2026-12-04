<?php

namespace Tests\Unit\Azure;

use App\Services\Azure\AgentAccionesService;
use App\Services\Azure\AgentRendimientoService;
use Tests\TestCase;

class AgentPantallasTest extends TestCase
{
    public function test_estima_el_costo_con_la_tarifa_de_gpt_41_mini(): void
    {
        $costo = app(AgentRendimientoService::class)->estimarCosto(65926, 171);

        $this->assertEqualsWithDelta(0.026644, $costo, 0.000001);
    }

    public function test_el_catalogo_sale_del_contrato_y_marca_lo_que_no_puede_hacer(): void
    {
        $catalogo = app(AgentAccionesService::class)->catalogo();

        $this->assertTrue($catalogo['disponible']);
        $servicios = collect($catalogo['grupos'])->firstWhere('nombre', 'Servicios');
        $this->assertNotNull($servicios);
        $this->assertStringContainsString('Solo consulta', $servicios['limite']);
        $this->assertNotEmpty($catalogo['reglas']);
        $this->assertNotEmpty($catalogo['fuera']);
        $this->assertGreaterThan(0, $catalogo['total']);
    }
}
