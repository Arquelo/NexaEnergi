<?php

namespace App\Http\Controllers\Cotizaciones;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cotizaciones\UpdateTarifaFueraVeranoRequest;
use App\Http\Resources\Cotizaciones\TarifaFueraVeranoResource;
use App\Models\Cotizaciones\Tarifa;
use App\Models\Cotizaciones\TarifaFueraVerano;
use App\Services\Cotizaciones\TarifaFueraVeranoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Orquesta el catálogo HTTP de tarifa fuera de verano.
 *
 * Lista y actualiza consumo/límite mediante TarifaFueraVeranoService.
 */
class CatTarifaFueraVeranoController extends Controller
{
    /**
     * Inyecta el servicio de tarifa fuera de verano.
     *
     * @param TarifaFueraVeranoService $fueraVeranoService Servicio de negocio.
     */
    public function __construct(
        protected TarifaFueraVeranoService $fueraVeranoService
    ) {}

    /**
     * Lista registros fuera de verano o muestra el índice.
     *
     * En AJAX/JSON responde con TarifaFueraVeranoResource;
     * en HTML renderiza la vista del catálogo.
     *
     * @param Request $request Si es AJAX, responde con data.
     * @param Tarifa $tarifa Tarifa padre (route model binding).
     * @return View|JsonResponse Vista del catálogo o JSON de registros.
     */
    public function index(Request $request, Tarifa $tarifa): View|JsonResponse
    {
        if ($request->ajax()) {
            $data = $this->fueraVeranoService->listarPorTarifa($tarifa);

            return response()->json(['data' => TarifaFueraVeranoResource::collection($data)]);
        }

        return view('cotizacion.catalogos.tarifas.tarifa_fuera_verano.index', compact('tarifa'));
    }

    /**
     * Muestra el formulario de edición de un registro fuera de verano.
     *
     * @param TarifaFueraVerano $TarifaFueraVerano Registro a editar.
     * @return View Vista de edición (modal/parcial).
     */
    public function edit(TarifaFueraVerano $TarifaFueraVerano): View
    {
        return view(
            'cotizacion.catalogos.tarifas.tarifa_fuera_verano.edit',
            compact('TarifaFueraVerano')
        );
    }

    /**
     * Actualiza consumo y límite de un registro fuera de verano.
     *
     * @param UpdateTarifaFueraVeranoRequest $request Datos validados.
     * @param TarifaFueraVerano $TarifaFueraVerano Registro a actualizar.
     * @return JsonResponse Mensaje de actualización o error.
     */
    public function update(
        UpdateTarifaFueraVeranoRequest $request,
        TarifaFueraVerano $TarifaFueraVerano
    ): JsonResponse {
        try {
            $this->fueraVeranoService->actualizar($TarifaFueraVerano, $request->validated());

            return response()->json(["message" => $this->msg_update]);
        } catch (\Exception $error) {
            return response()->json(["message" => $this->msg_error, "details" => $error->getMessage()], 400);
        }
    }
}
