<?php

namespace App\Http\Controllers\Cotizaciones;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cotizaciones\StoreCotizacionServicioRequest;
use App\Http\Resources\Cotizaciones\CotizacionServicioResource;
use App\Models\Cotizaciones\Cotizacion;
use App\Models\Cotizaciones\CotizacionServicio;
use App\Services\Cotizaciones\CotizacionServicioService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Orquesta el CRUD HTTP de servicios dentro de una cotización.
 *
 * Lista, agrega y elimina asociaciones; delega la lógica a CotizacionServicioService.
 */
class CotizacionServicioController extends Controller
{
    /**
     * Inyecta el servicio de servicios cotizados.
     *
     * @param CotizacionServicioService $cotizacionServicioService Servicio de negocio.
     */
    public function __construct(
        protected CotizacionServicioService $cotizacionServicioService
    ) {}

    /**
     * Lista servicios de la cotización activa o muestra el modal CRUD.
     *
     * En JSON responde con CotizacionServicioResource y la lista de
     * servicios aún disponibles. En HTML renderiza la vista del modal.
     *
     * @param Request $request Si espera JSON, responde con data.
     * @return View|JsonResponse Vista del modal o JSON de servicios cotizados.
     */
    public function index(Request $request): View|JsonResponse
    {
        $cotizacion = Cotizacion::findOrFail(session('cotizacion_id'));

        $serviciosDisponibles = $this->cotizacionServicioService->serviciosDisponibles($cotizacion->id);

        if ($request->expectsJson()) {
            $data = $this->cotizacionServicioService->listarDeCotizacion($cotizacion->id);

            return response()->json([
                'data' => CotizacionServicioResource::collection($data),
                'disponibles' => $serviciosDisponibles->map(fn ($servicio) => [
                    'id' => $servicio->id,
                    'servicio' => $servicio->servicio,
                ])->values(),
            ]);
        }

        return view('cotizacion.servicios', compact('cotizacion', 'serviciosDisponibles'));
    }

    /**
     * Asocia un servicio a la cotización.
     *
     * @param StoreCotizacionServicioRequest $request Datos validados.
     * @return JsonResponse Mensaje de creación o error.
     */
    public function store(StoreCotizacionServicioRequest $request): JsonResponse
    {
        try {
            $this->cotizacionServicioService->crear($request->validated());

            return response()->json(['message' => $this->msg_create]);
        } catch (\Exception $error) {
            return response()->json([
                'message' => $this->msg_error,
                'details' => $error->getMessage(),
            ], 400);
        }
    }

    /**
     * Elimina la asociación de un servicio con la cotización.
     *
     * @param CotizacionServicio $CotizacionServicio Registro pivote a eliminar.
     * @return JsonResponse Mensaje de eliminación o error.
     */
    public function destroy(CotizacionServicio $CotizacionServicio): JsonResponse
    {
        try {
            $this->cotizacionServicioService->eliminar($CotizacionServicio);

            return response()->json(['message' => $this->msg_delete]);
        } catch (\Exception $error) {
            return response()->json([
                'message' => $this->msg_error,
                'details' => $error->getMessage(),
            ], 400);
        }
    }
}
