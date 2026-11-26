<?php

namespace App\Http\Controllers\Cotizaciones;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cotizaciones\UpdateTarifaDetalleRequest;
use App\Http\Resources\Cotizaciones\TarifaDetalleResource;
use App\Models\Cotizaciones\Tarifa;
use App\Models\Cotizaciones\TarifaDetalle;
use App\Services\Cotizaciones\TarifaDetalleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Orquesta el catálogo HTTP de detalles de consumo por tarifa.
 *
 * Lista y actualiza rangos mediante TarifaDetalleService.
 */
class CatTarifaDetalleController extends Controller
{
    /**
     * Inyecta el servicio de detalles de tarifa.
     *
     * @param TarifaDetalleService $detalleService Servicio de negocio de detalles.
     */
    public function __construct(
        protected TarifaDetalleService $detalleService
    ) {}

    /**
     * Lista detalles de una tarifa o muestra el índice.
     *
     * En JSON responde con TarifaDetalleResource; en HTML
     * renderiza la vista del catálogo.
     *
     * @param Request $request Si espera JSON, responde con data.
     * @param Tarifa $tarifa Tarifa padre (route model binding).
     * @return View|JsonResponse Vista del catálogo o JSON de registros.
     */
    public function index(Request $request, Tarifa $tarifa): View|JsonResponse
    {
        if ($request->expectsJson()) {
            $data = $this->detalleService->listarPorTarifa($tarifa);

            return response()->json(['data' => TarifaDetalleResource::collection($data)]);
        }

        return view('cotizacion.catalogos.tarifas.tarifa_detalles.index', compact('tarifa'));
    }

    /**
     * Muestra el formulario de edición de un detalle.
     *
     * @param TarifaDetalle $TarifaDetalle Detalle a editar.
     * @return View Vista de edición (modal/parcial).
     */
    public function edit(TarifaDetalle $TarifaDetalle): View
    {
        return view('cotizacion.catalogos.tarifas.tarifa_detalles.edit', compact('TarifaDetalle'));
    }

    /**
     * Actualiza los rangos de consumo de un detalle.
     *
     * @param UpdateTarifaDetalleRequest $request Datos validados.
     * @param TarifaDetalle $TarifaDetalle Detalle a actualizar.
     * @return JsonResponse Mensaje de actualización o error.
     */
    public function update(UpdateTarifaDetalleRequest $request, TarifaDetalle $TarifaDetalle): JsonResponse
    {
        try {
            $this->detalleService->actualizar($TarifaDetalle, $request->validated());

            return response()->json(["message" => $this->msg_update]);
        } catch (\Exception $error) {
            return response()->json(["message" => $this->msg_error, "details" => $error->getMessage()], 400);
        }
    }
}
