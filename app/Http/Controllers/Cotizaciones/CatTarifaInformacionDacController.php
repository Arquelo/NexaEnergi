<?php

namespace App\Http\Controllers\Cotizaciones;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cotizaciones\UpdateTarifaInformacionDacRequest;
use App\Http\Resources\Cotizaciones\TarifaInformacionDacResource;
use App\Models\Cotizaciones\Tarifa;
use App\Models\Cotizaciones\TarifaInformacionDac;
use App\Services\Cotizaciones\TarifaInformacionDacService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Orquesta el catálogo HTTP de información DAC por tarifa.
 *
 * Lista y actualiza cargos DAC mediante TarifaInformacionDacService.
 */
class CatTarifaInformacionDacController extends Controller
{
    /**
     * Inyecta el servicio de información DAC.
     *
     * @param TarifaInformacionDacService $dacService Servicio de negocio DAC.
     */
    public function __construct(
        protected TarifaInformacionDacService $dacService
    ) {}

    /**
     * Lista información DAC de una tarifa o muestra el índice.
     *
     * En JSON (DataTables) devuelve TarifaInformacionDacResource;
     * en HTML renderiza la vista del catálogo.
     *
     * @param Request $request Si espera JSON, responde con data.
     * @param Tarifa $tarifa Tarifa padre (route model binding).
     * @return View|JsonResponse Vista del catálogo o JSON de registros.
     */
    public function index(Request $request, Tarifa $tarifa): View|JsonResponse
    {
        if ($request->expectsJson()) {
            $data = $this->dacService->listarPorTarifa($tarifa);

            return response()->json(['data' => TarifaInformacionDacResource::collection($data)]);
        }

        return view('cotizacion.catalogos.tarifas.tarifa_informacion_dac.index', compact('tarifa'));
    }

    /**
     * Muestra el formulario de edición de un registro DAC.
     *
     * @param TarifaInformacionDac $TarifaInformacionDac Registro a editar.
     * @return View Vista de edición (modal/parcial).
     */
    public function edit(TarifaInformacionDac $TarifaInformacionDac): View
    {
        return view(
            'cotizacion.catalogos.tarifas.tarifa_informacion_dac.edit',
            compact('TarifaInformacionDac')
        );
    }

    /**
     * Actualiza los cargos DAC de un registro.
     *
     * @param UpdateTarifaInformacionDacRequest $request Datos validados de cargos.
     * @param TarifaInformacionDac $TarifaInformacionDac Registro a actualizar.
     * @return JsonResponse Mensaje de actualización o error.
     */
    public function update(
        UpdateTarifaInformacionDacRequest $request,
        TarifaInformacionDac $TarifaInformacionDac
    ): JsonResponse {
        try {
            $this->dacService->actualizar($TarifaInformacionDac, $request->validated());

            return response()->json(["message" => $this->msg_update]);
        } catch (\Exception $error) {
            return response()->json(["message" => $this->msg_error, "details" => $error->getMessage()], 400);
        }
    }
}
