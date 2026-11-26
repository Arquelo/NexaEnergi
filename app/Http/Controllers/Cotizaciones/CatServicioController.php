<?php

namespace App\Http\Controllers\Cotizaciones;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cotizaciones\UpdateServicioRequest;
use App\Http\Resources\Cotizaciones\ServicioResource;
use App\Models\Cotizaciones\Servicio;
use App\Services\Cotizaciones\ServicioService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Orquesta el catálogo HTTP de servicios.
 *
 * Solo lista y actualiza (sin alta ni baja); delega la lógica a ServicioService
 * y usa ServicioResource en respuestas JSON.
 */
class CatServicioController extends Controller
{
    /**
     * Inyecta el servicio de catálogo de servicios.
     *
     * @param ServicioService $servicioService Servicio de negocio del catálogo.
     */
    public function __construct(
        protected ServicioService $servicioService
    ) {}

    /**
     * Lista servicios con filtros o muestra el índice.
     *
     * En JSON aplica filtros (servicio, descripción) y responde con ServicioResource.
     *
     * @param Request $request Puede incluir filtros y expectsJson.
     * @return View|JsonResponse Vista del catálogo o JSON de servicios.
     */
    public function index(Request $request): View|JsonResponse
    {
        if ($request->expectsJson()) {
            $data = $this->servicioService->listar(
                $request->servicio,
                $request->descripcion
            );

            return response()->json(['data' => ServicioResource::collection($data)]);
        }

        return view('cotizacion.catalogos.servicios.index');
    }

    /**
     * Muestra el formulario de edición de un servicio.
     *
     * @param Servicio $Servicio Servicio a editar.
     * @return View Vista de edición.
     */
    public function edit(Servicio $Servicio): View
    {
        return view('cotizacion.catalogos.servicios.edit', compact('Servicio'));
    }

    /**
     * Actualiza un servicio y opcionalmente reemplaza su imagen.
     *
     * @param UpdateServicioRequest $request Datos validados.
     * @param Servicio $Servicio Servicio a actualizar.
     * @return JsonResponse Mensaje de actualización o error.
     */
    public function update(UpdateServicioRequest $request, Servicio $Servicio): JsonResponse
    {
        try {
            $this->servicioService->actualizar(
                $Servicio,
                $request->validated(),
                $request->file('imagen')
            );

            return response()->json(['message' => $this->msg_update]);
        } catch (\Exception $error) {
            return response()->json([
                'message' => $this->msg_error,
                'details' => $error->getMessage(),
            ], 400);
        }
    }

    /**
     * Sirve el archivo de imagen del servicio.
     *
     * @param Servicio $Servicio Servicio dueño del archivo.
     * @return StreamedResponse Archivo desde disco local o 404.
     */
    public function mostrarImagen(Servicio $Servicio): StreamedResponse
    {
        return $this->servicioService->responderImagen($Servicio);
    }
}
