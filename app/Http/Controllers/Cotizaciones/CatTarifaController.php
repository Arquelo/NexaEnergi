<?php

namespace App\Http\Controllers\Cotizaciones;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cotizaciones\StoreTarifaRequest;
use App\Http\Requests\Cotizaciones\UpdateTarifaPdfEmpresarialRequest;
use App\Http\Requests\Cotizaciones\UpdateTarifaPdfResidencialRequest;
use App\Http\Requests\Cotizaciones\UpdateTarifaRequest;
use App\Http\Resources\Cotizaciones\TarifaResource;
use App\Models\Cotizaciones\Tarifa;
use App\Models\Cotizaciones\TarifaEmpresarialConfiguracion;
use App\Models\Cotizaciones\TarifaResidencialConfiguracion;
use App\Services\Cotizaciones\TarifaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Orquesta el catálogo HTTP de tarifas.
 *
 * Delega listado/CRUD y configuración PDF a TarifaService;
 * usa TarifaResource para respuestas JSON de DataTables.
 */
class CatTarifaController extends Controller
{
    /**
     * Inyecta el servicio de tarifas.
     *
     * @param TarifaService $tarifaService Servicio de negocio del catálogo.
     */
    public function __construct(
        protected TarifaService $tarifaService
    ) {}

    /**
     * Lista tarifas con filtros o muestra el índice del catálogo.
     *
     * En JSON aplica filtros opcionales (tarifa, tipo_tarifa_id) y
     * responde con TarifaResource; en HTML carga tipos para filtros.
     *
     * @param Request $request Puede incluir filtros y expectsJson.
     * @return View|JsonResponse Vista del catálogo o JSON de tarifas.
     */
    public function index(Request $request): View|JsonResponse
    {
        if ($request->expectsJson()) {
            $data = $this->tarifaService->listar($request->tarifa, $request->tipo_tarifa_id);

            return response()->json(['data' => TarifaResource::collection($data)]);
        }

        $tipos = $this->tarifaService->tiposTarifa();

        return view('cotizacion.catalogos.tarifas.index', compact('tipos'));
    }

    /**
     * Muestra el formulario de alta de tarifa.
     *
     * @return View Vista de creación con tipos de tarifa.
     */
    public function create(): View
    {
        $tipo_tarifas = $this->tarifaService->tiposTarifa();

        return view('cotizacion.catalogos.tarifas.create', compact('tipo_tarifas'));
    }

    /**
     * Crea una tarifa y su configuración base relacionada.
     *
     * @param StoreTarifaRequest $request Datos validados de la nueva tarifa.
     * @return JsonResponse Mensaje de creación o error.
     */
    public function store(StoreTarifaRequest $request): JsonResponse
    {
        try {
            $this->tarifaService->crear($request->validated());

            return response()->json(["message" => $this->msg_create]);
        } catch (\Exception $error) {
            return response()->json(["message" => $this->msg_error, "details" => $error->getMessage()], 400);
        }
    }

    /**
     * Muestra el formulario de edición de una tarifa.
     *
     * @param Tarifa $Tarifa Tarifa a editar.
     * @return View Vista de edición con tipos de tarifa.
     */
    public function edit(Tarifa $Tarifa): View
    {
        $tipo_tarifas = $this->tarifaService->tiposTarifa();

        return view('cotizacion.catalogos.tarifas.edit', compact('Tarifa', 'tipo_tarifas'));
    }

    /**
     * Actualiza los datos principales de una tarifa.
     *
     * @param UpdateTarifaRequest $request Datos validados.
     * @param Tarifa $Tarifa Tarifa a actualizar.
     * @return JsonResponse Mensaje de actualización o error.
     */
    public function update(UpdateTarifaRequest $request, Tarifa $Tarifa): JsonResponse
    {
        try {
            $this->tarifaService->actualizar($Tarifa, $request->validated());

            return response()->json(["message" => $this->msg_update]);
        } catch (\Exception $error) {
            return response()->json(["message" => $this->msg_error, "details" => $error->getMessage()], 400);
        }
    }

    /**
     * Elimina una tarifa del catálogo.
     *
     * @param Tarifa $Tarifa Tarifa a eliminar.
     * @return JsonResponse Mensaje de eliminación o error.
     */
    public function destroy(Tarifa $Tarifa): JsonResponse
    {
        try {
            $this->tarifaService->eliminar($Tarifa);

            return response()->json(["message" => $this->msg_delete]);
        } catch (\Exception $error) {
            return response()->json(["message" => $this->msg_error, "details" => $error->getMessage()], 400);
        }
    }

    /**
     * Muestra el formulario de configuración PDF residencial.
     *
     * @param TarifaResidencialConfiguracion $tarifa Configuración residencial.
     * @return View Vista de detalle PDF residencial.
     */
    public function mostrarDetallesPdfResidencial(TarifaResidencialConfiguracion $tarifa): View
    {
        return view('cotizacion.catalogos.tarifas.detalle_pdf_residencial', compact('tarifa'));
    }

    /**
     * Actualiza la configuración PDF residencial.
     *
     * @param UpdateTarifaPdfResidencialRequest $request Datos validados del PDF.
     * @param TarifaResidencialConfiguracion $tarifa Configuración a actualizar.
     * @return JsonResponse Mensaje de actualización o error.
     */
    public function actualizarDetallesPdfResidencial(
        UpdateTarifaPdfResidencialRequest $request,
        TarifaResidencialConfiguracion $tarifa
    ): JsonResponse {
        try {
            $this->tarifaService->actualizarPdfResidencial($tarifa, $request->validated());

            return response()->json(["message" => $this->msg_update]);
        } catch (\Exception $error) {
            return response()->json(["message" => $this->msg_error, "details" => $error->getMessage()], 400);
        }
    }

    /**
     * Muestra el formulario de configuración PDF empresarial.
     *
     * @param TarifaEmpresarialConfiguracion $tarifa Configuración empresarial.
     * @return View Vista de detalle PDF empresarial.
     */
    public function mostrarDetallesPdfEmpresarial(TarifaEmpresarialConfiguracion $tarifa): View
    {
        return view('cotizacion.catalogos.tarifas.detalle_pdf_empresarial', compact('tarifa'));
    }

    /**
     * Actualiza la configuración PDF empresarial.
     *
     * @param UpdateTarifaPdfEmpresarialRequest $request Datos validados del PDF.
     * @param TarifaEmpresarialConfiguracion $tarifa Configuración a actualizar.
     * @return JsonResponse Mensaje de actualización o error.
     */
    public function actualizarDetallesPdfEmpresarial(
        UpdateTarifaPdfEmpresarialRequest $request,
        TarifaEmpresarialConfiguracion $tarifa
    ): JsonResponse {
        try {
            $this->tarifaService->actualizarPdfEmpresarial($tarifa, $request->validated());

            return response()->json(["message" => $this->msg_update]);
        } catch (\Exception $error) {
            return response()->json(["message" => $this->msg_error, "details" => $error->getMessage()], 400);
        }
    }
}
