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

        $data = TarifaResource::collection($tarifas);
        $this->logAgentIo(__METHOD__, $filtros, $data);

        return $this->agentSuccess($data);
    }

    /**
     * Detalle de una tarifa.
     */
    public function show(Tarifa $tarifa): JsonResponse
    {
        $tarifa->load('tipoTarifa');
        $data = new TarifaResource($tarifa);
        $this->logAgentIo(__METHOD__, ['tarifa_id' => $tarifa->id], $data);

        return $this->agentSuccess($data);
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
                    return $this->agentError('Error de validación', $validator->errors(), 422);
                }
            }

            $this->tarifaService->actualizar($tarifa, $datos);
            $data = new TarifaResource($tarifa->fresh('tipoTarifa'));
            $this->logAgentIo(__METHOD__, [
                'tarifa_id' => $tarifa->id,
                ...$payload,
            ], $data);

            return $this->agentSuccess(
                $data,
                'Tarifa actualizada correctamente'
            );
        } catch (\Throwable $e) {
            if ($response = $this->agentExceptionResponse($e)) {
                $this->logAgentIo(__METHOD__, $payload, ['error' => $e->getMessage()]);

                return $response;
            }

            $this->logAgentIo(__METHOD__, $payload, ['error' => $e->getMessage()]);

            return $this->agentError('No se pudo actualizar la tarifa', $e->getMessage());
        }
    }
}
