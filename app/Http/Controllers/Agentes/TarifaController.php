<?php

namespace App\Http\Controllers\Agentes;

use App\Http\Controllers\Agentes\Concerns\ResolvesAgentLookups;
use App\Http\Controllers\Agentes\Concerns\RespondsAsAgent;
use App\Http\Controllers\Controller;
use App\Http\Requests\Agentes\UpdateTarifaRequest;
use App\Http\Resources\Agentes\TarifaResource;
use App\Models\Cotizaciones\Tarifa;
use App\Services\Cotizaciones\TarifaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

/**
 * API de tarifas para el agente externo (consulta y actualización).
 */
class TarifaController extends Controller
{
    use RespondsAsAgent;
    use ResolvesAgentLookups;

    public function __construct(
        protected TarifaService $tarifaService
    ) {}

    /**
     * Lista tarifas. Filtros: tarifa, tipo_tarifa_id, sort, fechas, limit.
     */
    public function index(Request $request): JsonResponse
    {
        $filtros = $request->query();
        $tarifas = $this->tarifaService->buscarParaAgente($filtros);

        return $this->agentSuccess(
            TarifaResource::collection($tarifas),
            'OK',
            200,
            $filtros
        );
    }

    /**
     * Detalle de una tarifa.
     */
    public function show(Tarifa $tarifa): JsonResponse
    {
        $tarifa->load('tipoTarifa');

        return $this->agentSuccess(
            new TarifaResource($tarifa),
            'OK',
            200,
            ['tarifa_id' => $tarifa->id]
        );
    }

    /**
     * Actualiza datos principales de una tarifa por ID o buscar_tarifa.
     */
    public function update(UpdateTarifaRequest $request, ?Tarifa $tarifa = null): JsonResponse
    {
        $payload = $request->validated();

        try {
            $tarifa ??= $this->tarifaService->resolverUnicoParaAgente(
                $this->extractLookupCriteria($payload, [
                    'id',
                    'buscar_tarifa',
                ])
            );

            $datos = $this->exceptLookupKeys($payload);
            unset($datos['id']);

            if (isset($datos['tarifa'])) {
                $validator = Validator::make(
                    ['tarifa' => $datos['tarifa']],
                    ['tarifa' => [Rule::unique(Tarifa::class, 'tarifa')->ignore($tarifa->id)]]
                );

                if ($validator->fails()) {
                    return $this->agentError('Error de validación', $validator->errors(), 422, $payload);
                }
            }

            $this->tarifaService->actualizar($tarifa, $datos);

            return $this->agentSuccess(
                new TarifaResource($tarifa->fresh('tipoTarifa')),
                'Tarifa actualizada correctamente',
                200,
                ['tarifa_id' => $tarifa->id, ...$payload]
            );
        } catch (\Throwable $e) {
            if ($response = $this->agentExceptionResponse($e, $payload)) {
                return $response;
            }

            return $this->agentError('No se pudo actualizar la tarifa', $e->getMessage(), 400, $payload);
        }
    }
}
