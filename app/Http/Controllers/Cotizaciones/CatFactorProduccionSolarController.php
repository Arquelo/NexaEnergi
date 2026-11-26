<?php

namespace App\Http\Controllers\Cotizaciones;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cotizaciones\UpdateFactorProduccionSolarRequest;
use App\Http\Resources\Cotizaciones\FactorProduccionSolarResource;
use App\Models\Cotizaciones\FactorProduccionSolar;
use App\Services\Cotizaciones\FactorProduccionSolarService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Orquesta el catálogo HTTP de factores de producción solar.
 *
 * Lista y actualiza valores mediante FactorProduccionSolarService.
 */
class CatFactorProduccionSolarController extends Controller
{
    /**
     * Inyecta el servicio de factores.
     *
     * @param FactorProduccionSolarService $factorService Servicio de negocio.
     */
    public function __construct(
        protected FactorProduccionSolarService $factorService
    ) {}

    /**
     * Lista factores o muestra el índice del catálogo.
     *
     * En JSON responde con FactorProduccionSolarResource.
     *
     * @param Request $request Si espera JSON, responde con data.
     * @return View|JsonResponse Vista del catálogo o JSON de factores.
     */
    public function index(Request $request): View|JsonResponse
    {
        if ($request->expectsJson()) {
            $data = $this->factorService->listar();

            return response()->json(['data' => FactorProduccionSolarResource::collection($data)]);
        }

        return view('cotizacion.catalogos.factores_produccion_solar.index');
    }

    /**
     * Muestra el formulario de edición de un factor.
     *
     * @param FactorProduccionSolar $FactorProduccionSolar Factor a editar.
     * @return View Vista de edición.
     */
    public function edit(FactorProduccionSolar $FactorProduccionSolar): View
    {
        return view('cotizacion.catalogos.factores_produccion_solar.edit', [
            'factor' => $FactorProduccionSolar,
        ]);
    }

    /**
     * Actualiza el valor numérico de un factor.
     *
     * @param UpdateFactorProduccionSolarRequest $request Datos validados (valor).
     * @param FactorProduccionSolar $FactorProduccionSolar Factor a actualizar.
     * @return JsonResponse Confirmación o error.
     */
    public function update(
        UpdateFactorProduccionSolarRequest $request,
        FactorProduccionSolar $FactorProduccionSolar
    ): JsonResponse {
        try {
            $this->factorService->actualizar($FactorProduccionSolar, $request->validated());

            return response()->json(['message' => 'Factor actualizado correctamente.']);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Ocurrió un error al actualizar el factor.',
                'details' => $e->getMessage(),
            ], 400);
        }
    }
}
