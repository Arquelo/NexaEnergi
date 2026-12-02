<?php

namespace App\Http\Controllers\Agentes;

use App\Http\Controllers\Agentes\Concerns\RespondsAsAgent;
use App\Http\Controllers\Controller;
use App\Http\Requests\Agentes\StoreClienteRequest;
use App\Http\Requests\Agentes\UpdateClienteRequest;
use App\Http\Resources\Agentes\ClienteResource;
use App\Models\Cotizaciones\Cliente;
use App\Services\Cotizaciones\ClienteService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API de clientes para el agente externo.
 *
 * Consulta, alta, actualización y baja del catálogo cot_clientes.
 */
class ClienteController extends Controller
{
    use RespondsAsAgent;

    public function __construct(
        protected ClienteService $clienteService
    ) {}

    /**
     * Lista clientes. Filtros: nombre, correo, telefono, servicio_cfe.
     */
    public function index(Request $request): JsonResponse
    {
        $clientes = $this->clienteService->listar(
            $request->query('nombre'),
            $request->query('correo'),
            $request->query('telefono'),
            $request->query('servicio_cfe')
        );

        $data = ClienteResource::collection($clientes);
        $this->logAgentIo(__METHOD__, $request->query(), $data);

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
            $this->logAgentIo(__METHOD__, $request->validated(), [
                'error' => $e->getMessage(),
            ]);

            return $this->agentError('No se pudo crear el cliente', $e->getMessage());
        }
    }

    /**
     * Actualiza un cliente.
     */
    public function update(UpdateClienteRequest $request, Cliente $cliente): JsonResponse
    {
        try {
            $this->clienteService->actualizar($cliente, $request->validated());
            $data = new ClienteResource($cliente->fresh());
            $this->logAgentIo(__METHOD__, [
                'cliente_id' => $cliente->id,
                ...$request->validated(),
            ], $data);

            return $this->agentSuccess(
                $data,
                'Cliente actualizado correctamente'
            );
        } catch (\Throwable $e) {
            $this->logAgentIo(__METHOD__, [
                'cliente_id' => $cliente->id,
                ...$request->validated(),
            ], [
                'error' => $e->getMessage(),
            ]);

            return $this->agentError('No se pudo actualizar el cliente', $e->getMessage());
        }
    }

    /**
     * Elimina un cliente.
     */
    public function destroy(Cliente $cliente): JsonResponse
    {
        try {
            $payload = ['cliente_id' => $cliente->id];
            $this->clienteService->eliminar($cliente);
            $this->logAgentIo(__METHOD__, $payload, null);

            return $this->agentSuccess(null, 'Cliente eliminado correctamente');
        } catch (\Throwable $e) {
            $this->logAgentIo(__METHOD__, ['cliente_id' => $cliente->id], [
                'error' => $e->getMessage(),
            ]);

            return $this->agentError('No se pudo eliminar el cliente', $e->getMessage());
        }
    }
}
