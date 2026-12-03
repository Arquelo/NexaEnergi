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

        return $this->agentSuccess(
            ClienteResource::collection($clientes),
            'OK',
            200,
            $filtros
        );
    }

    /**
     * Detalle de un cliente.
     */
    public function show(Cliente $cliente): JsonResponse
    {
        return $this->agentSuccess(
            new ClienteResource($cliente),
            'OK',
            200,
            ['cliente_id' => $cliente->id]
        );
    }

    /**
     * Crea un cliente.
     */
    public function store(StoreClienteRequest $request): JsonResponse
    {
        $payload = $request->validated();

        try {
            $cliente = $this->clienteService->crear($payload);

            return $this->agentSuccess(
                new ClienteResource($cliente),
                'Cliente creado correctamente',
                201,
                $payload
            );
        } catch (\Throwable $e) {
            if ($response = $this->agentExceptionResponse($e, $payload)) {
                return $response;
            }

            return $this->agentError('No se pudo crear el cliente', $e->getMessage(), 400, $payload);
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
                    return $this->agentError('Error de validación', $validator->errors(), 422, $payload);
                }
            }

            $this->clienteService->actualizar($cliente, $datos);

            return $this->agentSuccess(
                new ClienteResource($cliente->fresh()),
                'Cliente actualizado correctamente',
                200,
                ['cliente_id' => $cliente->id, ...$payload]
            );
        } catch (\Throwable $e) {
            if ($response = $this->agentExceptionResponse($e, $payload)) {
                return $response;
            }

            return $this->agentError('No se pudo actualizar el cliente', $e->getMessage(), 400, $payload);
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

            return $this->agentSuccess(null, 'Cliente eliminado correctamente', 200, $logPayload);
        } catch (\Throwable $e) {
            if ($response = $this->agentExceptionResponse($e, $payload)) {
                return $response;
            }

            return $this->agentError('No se pudo eliminar el cliente', $e->getMessage(), 400, $payload);
        }
    }
}
