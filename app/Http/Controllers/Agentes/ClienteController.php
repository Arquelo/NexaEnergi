<?php

namespace App\Http\Controllers\Agentes;

use App\Http\Controllers\Agentes\Concerns\ResolvesAgentLookups;
use App\Http\Controllers\Agentes\Concerns\RespondsAsAgent;
use App\Http\Controllers\Controller;
use App\Http\Requests\Agentes\StoreClienteRequest;
use App\Http\Requests\Agentes\UpdateClienteRequest;
use App\Http\Resources\Agentes\ClienteResource;
use App\Models\Cotizaciones\Cliente;
use App\Services\Cotizaciones\ClienteService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;

/**
 * API de clientes para el agente externo.
 *
 * Consulta, alta, actualización y baja del catálogo cot_clientes.
 */
class ClienteController extends Controller
{
    use RespondsAsAgent;
    use ResolvesAgentLookups;

    public function __construct(
        protected ClienteService $clienteService
    ) {}

    /**
     * Lista clientes. Filtros: nombre, correo, telefono, servicio_cfe, sort, fechas, limit.
     */
    public function index(Request $request): JsonResponse
    {
        $filtros = $request->query();
        $clientes = $this->clienteService->buscarParaAgente($filtros);

        $data = ClienteResource::collection($clientes);
        $this->logAgentIo(__METHOD__, $filtros, $data);

        return $this->agentSuccess($data);
    }

    /**
     * Detalle de un cliente.
     */
    public function show(Cliente $cliente): JsonResponse
    {
        $data = new ClienteResource($cliente);
        $this->logAgentIo(__METHOD__, ['cliente_id' => $cliente->id], $data);

        return $this->agentSuccess($data);
    }

    /**
     * Crea un cliente.
     */
    public function store(StoreClienteRequest $request): JsonResponse
    {
        try {
            $cliente = $this->clienteService->crear($request->validated());
            $data = new ClienteResource($cliente);
            $this->logAgentIo(__METHOD__, $request->validated(), $data);

            return $this->agentSuccess(
                $data,
                'Cliente creado correctamente',
                201
            );
        } catch (\Throwable $e) {
            if ($response = $this->agentExceptionResponse($e)) {
                $this->logAgentIo(__METHOD__, $request->validated(), ['error' => $e->getMessage()]);

                return $response;
            }

            $this->logAgentIo(__METHOD__, $request->validated(), [
                'error' => $e->getMessage(),
            ]);

            return $this->agentError('No se pudo crear el cliente', $e->getMessage());
        }
    }

    /**
     * Actualiza un cliente por ID de ruta o por criterios buscar_*.
     */
    public function update(UpdateClienteRequest $request, ?Cliente $cliente = null): JsonResponse
    {
        $payload = $request->validated();

        try {
            $cliente ??= $this->clienteService->resolverUnicoParaAgente(
                $this->extractLookupCriteria($payload, [
                    'id',
                    'buscar_nombre',
                    'buscar_correo',
                    'buscar_telefono',
                    'buscar_servicio_cfe',
                ])
            );

            $datos = $this->exceptLookupKeys($payload);
            unset($datos['id']);

            if (isset($datos['telefono'])) {
                $validator = Validator::make(
                    ['telefono' => $datos['telefono']],
                    ['telefono' => [Rule::unique(Cliente::class, 'telefono')->ignore($cliente->id)]]
                );

                if ($validator->fails()) {
                    return $this->agentError('Error de validación', $validator->errors(), 422);
                }
            }

            $this->clienteService->actualizar($cliente, $datos);
            $data = new ClienteResource($cliente->fresh());
            $this->logAgentIo(__METHOD__, [
                'cliente_id' => $cliente->id,
                ...$payload,
            ], $data);

            return $this->agentSuccess(
                $data,
                'Cliente actualizado correctamente'
            );
        } catch (\Throwable $e) {
            if ($response = $this->agentExceptionResponse($e)) {
                $this->logAgentIo(__METHOD__, $payload, ['error' => $e->getMessage()]);

                return $response;
            }

            $this->logAgentIo(__METHOD__, $payload, [
                'error' => $e->getMessage(),
            ]);

            return $this->agentError('No se pudo actualizar el cliente', $e->getMessage());
        }
    }

    /**
     * Elimina un cliente por ID de ruta o por criterios buscar_*.
     */
    public function destroy(Request $request, ?Cliente $cliente = null): JsonResponse
    {
        $payload = $request->all();

        try {
            $cliente ??= $this->clienteService->resolverUnicoParaAgente(
                $this->extractLookupCriteria($payload, [
                    'id',
                    'buscar_nombre',
                    'buscar_correo',
                    'buscar_telefono',
                    'buscar_servicio_cfe',
                ])
            );

            $logPayload = ['cliente_id' => $cliente->id, ...$payload];
            $this->clienteService->eliminar($cliente);
            $this->logAgentIo(__METHOD__, $logPayload, null);

            return $this->agentSuccess(null, 'Cliente eliminado correctamente');
        } catch (\Throwable $e) {
            if ($response = $this->agentExceptionResponse($e)) {
                $this->logAgentIo(__METHOD__, $payload, ['error' => $e->getMessage()]);

                return $response;
            }

            $this->logAgentIo(__METHOD__, $payload, [
                'error' => $e->getMessage(),
            ]);

            return $this->agentError('No se pudo eliminar el cliente', $e->getMessage());
        }
    }
}
