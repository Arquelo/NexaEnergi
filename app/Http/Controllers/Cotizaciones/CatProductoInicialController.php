<?php

namespace App\Http\Controllers\Cotizaciones;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cotizaciones\StoreProductoInicialRequest;
use App\Http\Resources\Cotizaciones\ProductosInicialesResource;
use App\Models\Cotizaciones\ProductoInicial;
use App\Services\Cotizaciones\ProductoInicialService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Orquesta el catálogo HTTP de productos iniciales de cotización.
 *
 * Delega listado/alta/baja a ProductoInicialService.
 */
class CatProductoInicialController extends Controller
{
    /**
     * Inyecta el servicio de productos iniciales.
     *
     * @param ProductoInicialService $productoInicialService Servicio de negocio.
     */
    public function __construct(
        protected ProductoInicialService $productoInicialService
    ) {}

    /**
     * Lista productos iniciales o muestra el índice.
     *
     * En JSON responde con ProductosInicialesResource.
     *
     * @param Request $request Si espera JSON, responde con data.
     * @return View|JsonResponse Vista del catálogo o JSON de registros.
     */
    public function index(Request $request): View|JsonResponse
    {
        if ($request->expectsJson()) {
            $data = $this->productoInicialService->listar();

            return response()->json(['data' => ProductosInicialesResource::collection($data)]);
        }

        return view('cotizacion.catalogos.productos_iniciales.index');
    }

    /**
     * Muestra el formulario para registrar un producto inicial.
     *
     * Carga solo productos tipo 3 aún no registrados como iniciales.
     *
     * @return View Vista de creación.
     */
    public function create(): View
    {
        $productos = $this->productoInicialService->productosDisponibles();

        return view('cotizacion.catalogos.productos_iniciales.create', compact('productos'));
    }

    /**
     * Registra un producto como inicial de cotización.
     *
     * @param StoreProductoInicialRequest $request Datos validados.
     * @return JsonResponse Mensaje de creación o error.
     */
    public function store(StoreProductoInicialRequest $request): JsonResponse
    {
        try {
            $this->productoInicialService->crear($request->validated());

            return response()->json(['message' => $this->msg_create]);
        } catch (\Exception $error) {
            return response()->json(["message" => $this->msg_error, "details" => $error->getMessage()], 400);
        }
    }

    /**
     * Elimina un producto inicial.
     *
     * @param ProductoInicial $ProductosIniciale Registro a eliminar (route binding).
     * @return JsonResponse Mensaje de eliminación o error.
     */
    public function destroy(ProductoInicial $ProductosIniciale): JsonResponse
    {
        try {
            $this->productoInicialService->eliminar($ProductosIniciale);

            return response()->json(["message" => $this->msg_delete]);
        } catch (\Exception $error) {
            return response()->json(["message" => $this->msg_error, "details" => $error->getMessage()], 400);
        }
    }
}
