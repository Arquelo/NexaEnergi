<?php

namespace App\Http\Controllers\Agentes;

use App\Http\Controllers\Agentes\Concerns\RespondsAsAgent;
use App\Http\Controllers\Controller;
use App\Http\Requests\Agentes\UpdateTarifaRequest;
use App\Http\Resources\Agentes\TarifaResource;
use App\Models\Cotizaciones\Tarifa;
use App\Services\Cotizaciones\TarifaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API de tarifas para el agente externo (consulta y actualización).
 */
class TarifaController extends Controller
{
    use RespondsAsAgent;

    public function __construct(
        protected TarifaService $tarifaService
    ) {}

    /**
     * Lista tarifas. Filtros: tarifa, tipo_tarifa_id.
     */
    public function index(Request $request): JsonResponse
    {
        $tarifas = $this->tarifaService->listar(
            $request->query('tarifa'),
            $request->query('tipo_tarifa_id')
        );

        return $this->agentSuccess(TarifaResource::collection($tarifas));
    }

    /**
     * Detalle de una tarifa.
     */
    public function show(Tarifa $tarifa): JsonResponse
    {
        $tarifa->load('tipoTarifa');

        return $this->agentSuccess(new TarifaResource($tarifa));
    }

    /**
     * Actualiza datos principales de una tarifa.
     */
    public function update(UpdateTarifaRequest $request, Tarifa $tarifa): JsonResponse
    {
        try {
            $this->tarifaService->actualizar($tarifa, $request->validated());
            $tarifa->load('tipoTarifa');

            return $this->agentSuccess(
                new TarifaResource($tarifa->fresh('tipoTarifa')),
                'Tarifa actualizada correctamente'
            );
        } catch (\Throwable $e) {
            return $this->agentError('No se pudo actualizar la tarifa', $e->getMessage());
        }
    }
}
