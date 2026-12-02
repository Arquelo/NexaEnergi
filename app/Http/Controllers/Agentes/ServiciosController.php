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
     * Lista servicios. Filtros: servicio, descripcion, sort, fechas, limit.
     */
    public function index(Request $request): JsonResponse
    {
        $filtros = $request->query();
        $servicios = $this->servicioService->buscarParaAgente($filtros);

        $data = ServicioResource::collection($servicios);
        $this->logAgentIo(__METHOD__, $filtros, $data);

        return $this->agentSuccess($data);
    }

    /**
     * Detalle de un servicio.
     */
    public function show(Servicio $servicio): JsonResponse
    {
        $data = new ServicioResource($servicio);
        $this->logAgentIo(__METHOD__, ['servicio_id' => $servicio->id], $data);

        return $this->agentSuccess($data);
    }
}
