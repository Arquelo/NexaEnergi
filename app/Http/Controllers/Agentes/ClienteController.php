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

        return $this->agentSuccess(ClienteResource::collection($clientes));
    }

    /**
     * Detalle de un cliente.
     */
    public function show(Cliente $cliente): JsonResponse
    {
        return $this->agentSuccess(new ClienteResource($cliente));
    }

    /**
     * Crea un cliente.
     */
    public function store(StoreClienteRequest $request): JsonResponse
    {
        try {
            $cliente = $this->clienteService->crear($request->validated());

            return $this->agentSuccess(
                new ClienteResource($cliente),
                'Cliente creado correctamente',
                201
            );
        } catch (\Throwable $e) {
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

            return $this->agentSuccess(
                new ClienteResource($cliente->fresh()),
                'Cliente actualizado correctamente'
            );
        } catch (\Throwable $e) {
            return $this->agentError('No se pudo actualizar el cliente', $e->getMessage());
        }
    }

    /**
     * Elimina un cliente.
     */
    public function destroy(Cliente $cliente): JsonResponse
    {
        try {
            $this->clienteService->eliminar($cliente);

            return $this->agentSuccess(null, 'Cliente eliminado correctamente');
        } catch (\Throwable $e) {
            return $this->agentError('No se pudo eliminar el cliente', $e->getMessage());
        }
    }
}
