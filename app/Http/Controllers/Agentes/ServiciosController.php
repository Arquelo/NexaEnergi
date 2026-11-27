<?php

namespace App\Http\Controllers\Agentes;

use App\Http\Controllers\Agentes\Concerns\RespondsAsAgent;
use App\Http\Controllers\Controller;
use App\Http\Resources\Agentes\ServicioResource;
use App\Models\Cotizaciones\Servicio;
use App\Services\Cotizaciones\ServicioService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API de servicios para el agente externo (solo consulta).
 */
class ServiciosController extends Controller
{
    use RespondsAsAgent;

    public function __construct(
        protected ServicioService $servicioService
    ) {}

    /**
     * Lista servicios. Filtros: servicio, descripcion.
     */
    public function index(Request $request): JsonResponse
    {
        $servicios = $this->servicioService->listar(
            $request->query('servicio'),
            $request->query('descripcion')
        );

        return $this->agentSuccess(ServicioResource::collection($servicios));
    }

    /**
     * Detalle de un servicio.
     */
    public function show(Servicio $servicio): JsonResponse
    {
        return $this->agentSuccess(new ServicioResource($servicio));
    }
}
