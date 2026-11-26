<?php

namespace App\Http\Controllers\Cotizaciones;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cotizaciones\StoreClienteRequest;
use App\Http\Requests\Cotizaciones\UpdateClienteRequest;
use App\Http\Resources\Cotizaciones\ClienteResource;
use App\Models\Cotizaciones\Cliente;
use App\Services\Cotizaciones\ClienteService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Orquesta el catálogo HTTP de clientes.
 *
 * Delega listado/CRUD e imagen a ClienteService; usa ClienteResource en JSON.
 */
class CatClienteController extends Controller
{
    /**
     * Inyecta el servicio de clientes.
     *
     * @param ClienteService $clienteService Servicio de negocio del catálogo.
     */
    public function __construct(
        protected ClienteService $clienteService
    ) {}

    /**
     * Lista clientes con filtros o muestra el índice.
     *
     * En JSON aplica filtros (nombre, correo, teléfono, servicio CFE)
     * y responde con ClienteResource.
     *
     * @param Request $request Puede incluir filtros y expectsJson.
     * @return View|JsonResponse Vista del catálogo o JSON de clientes.
     */
    public function index(Request $request): View|JsonResponse
    {
        if ($request->expectsJson()) {
            $data = $this->clienteService->listar(
                $request->nombre,
                $request->correo,
                $request->telefono,
                $request->servicio_cfe
            );

            return response()->json(['data' => ClienteResource::collection($data)]);
        }

        return view('cotizacion.catalogos.clientes.index');
    }

    /**
     * Muestra el formulario de alta de cliente.
     *
     * @return View Vista de creación.
     */
    public function create(): View
    {
        return view('cotizacion.catalogos.clientes.create');
    }

    /**
     * Registra un nuevo cliente y opcionalmente su imagen.
     *
     * @param StoreClienteRequest $request Datos validados del cliente.
     * @return JsonResponse Mensaje de creación o error.
     */
    public function store(StoreClienteRequest $request): JsonResponse
    {
        try {
            $this->clienteService->crear(
                $request->validated(),
                $request->file('instalacion_prevista')
            );

            return response()->json(["message" => $this->msg_create]);
        } catch (\Exception $error) {
            return response()->json(["message" => $this->msg_error, "details" => $error->getMessage()], 400);
        }
    }

    /**
     * Muestra el formulario de edición de un cliente.
     *
     * @param Cliente $Cliente Cliente a editar.
     * @return View Vista de edición.
     */
    public function edit(Cliente $Cliente): View
    {
        return view('cotizacion.catalogos.clientes.edit', compact('Cliente'));
    }

    /**
     * Actualiza un cliente y opcionalmente reemplaza su imagen.
     *
     * @param UpdateClienteRequest $request Datos validados.
     * @param Cliente $Cliente Cliente a actualizar.
     * @return JsonResponse Mensaje de actualización o error.
     */
    public function update(UpdateClienteRequest $request, Cliente $Cliente): JsonResponse
    {
        try {
            $this->clienteService->actualizar(
                $Cliente,
                $request->validated(),
                $request->file('instalacion_prevista')
            );

            return response()->json(["message" => $this->msg_update]);
        } catch (\Exception $error) {
            return response()->json(["message" => $this->msg_error, "details" => $error->getMessage()], 400);
        }
    }

    /**
     * Sirve el archivo de instalación prevista del cliente.
     *
     * @param Cliente $Cliente Cliente dueño del archivo.
     * @return StreamedResponse Archivo desde disco local o 404.
     */
    public function mostrarInstalacionPrevista(Cliente $Cliente): StreamedResponse
    {
        return $this->clienteService->responderInstalacionPrevista($Cliente);
    }

    /**
     * Elimina un cliente y su imagen asociada si existe.
     *
     * @param Cliente $Cliente Cliente a eliminar.
     * @return JsonResponse Mensaje de eliminación o error.
     */
    public function destroy(Cliente $Cliente): JsonResponse
    {
        try {
            $this->clienteService->eliminar($Cliente);

            return response()->json(["message" => $this->msg_delete]);
        } catch (\Exception $error) {
            return response()->json(["message" => $this->msg_error, "details" => $error->getMessage()], 400);
        }
    }
}
