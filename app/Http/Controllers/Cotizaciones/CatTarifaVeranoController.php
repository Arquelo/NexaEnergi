<?php

namespace App\Http\Controllers\Cotizaciones;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cotizaciones\UpdateTarifaVeranoRequest;
use App\Http\Resources\Cotizaciones\TarifaVeranoResource;
use App\Models\Cotizaciones\Tarifa;
use App\Models\Cotizaciones\TarifaVerano;
use App\Services\Cotizaciones\TarifaVeranoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Orquesta el catálogo HTTP de tarifa verano.
 *
 * Lista y actualiza consumo/límite mediante TarifaVeranoService.
 */
class CatTarifaVeranoController extends Controller
{
    /**
     * Inyecta el servicio de tarifa verano.
     *
     * @param TarifaVeranoService $veranoService Servicio de negocio de verano.
     */
    public function __construct(
        protected TarifaVeranoService $veranoService
    ) {}

    /**
     * Lista registros de verano de una tarifa o muestra el índice.
     *
     * En AJAX/JSON (DataTables) devuelve TarifaVeranoResource;
     * en HTML renderiza la vista del catálogo.
     *
     * @param Request $request Si es AJAX, responde con data.
     * @param Tarifa $tarifa Tarifa padre (route model binding).
     * @return View|JsonResponse Vista del catálogo o JSON de registros.
     */
    public function index(Request $request, Tarifa $tarifa): View|JsonResponse
    {
        if ($request->ajax()) {
            $data = $this->veranoService->listarPorTarifa($tarifa);

            return response()->json(['data' => TarifaVeranoResource::collection($data)]);
        }

        return view('cotizacion.catalogos.tarifas.tarifa_verano.index', compact('tarifa'));
    }

    /**
     * Muestra el formulario de edición de un registro de verano.
     *
     * @param TarifaVerano $TarifaVerano Registro a editar.
     * @return View Vista de edición (modal/parcial).
     */
    public function edit(TarifaVerano $TarifaVerano): View
    {
        return view('cotizacion.catalogos.tarifas.tarifa_verano.edit', compact('TarifaVerano'));
    }

    /**
     * Actualiza consumo y límite de un registro de verano.
     *
     * @param UpdateTarifaVeranoRequest $request Datos validados.
     * @param TarifaVerano $TarifaVerano Registro a actualizar.
     * @return JsonResponse Mensaje de actualización o error.
     */
    public function update(UpdateTarifaVeranoRequest $request, TarifaVerano $TarifaVerano): JsonResponse
    {
        try {
            $this->veranoService->actualizar($TarifaVerano, $request->validated());

            return response()->json(["message" => $this->msg_update]);
        } catch (\Exception $error) {
            return response()->json(["message" => $this->msg_error, "details" => $error->getMessage()], 400);
        }
    }
}
