<?php

namespace App\Http\Controllers\Cotizaciones;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cotizaciones\StoreProductoRequest;
use App\Http\Requests\Cotizaciones\UpdateProductoRequest;
use App\Http\Resources\Cotizaciones\ProductosResource;
use App\Models\Cotizaciones\Producto;
use App\Services\Cotizaciones\ProductoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Orquesta el catálogo HTTP de productos.
 *
 * Delega listado/CRUD y foto a ProductoService; usa ProductosResource en JSON.
 */
class CatProductosController extends Controller
{
    /**
     * Inyecta el servicio de productos.
     *
     * @param ProductoService $productoService Servicio de negocio del catálogo.
     */
    public function __construct(
        protected ProductoService $productoService
    ) {}

    /**
     * Lista productos con filtros o muestra el índice.
     *
     * En JSON aplica filtros de producto/características/marca/categoría/moneda;
     * en HTML carga monedas y categorías para filtros.
     *
     * @param Request $request Puede incluir filtros y expectsJson.
     * @return View|JsonResponse Vista del catálogo o JSON de productos.
     */
    public function index(Request $request): View|JsonResponse
    {
        if ($request->expectsJson()) {
            $data = $this->productoService->listar(
                $request->producto,
                $request->caracteristicas,
                $request->marca,
                $request->categoria_id,
                $request->moneda_id
            );

            return response()->json(['data' => ProductosResource::collection($data)]);
        }

        $filtros = $this->productoService->datosFiltrosIndex();
        $monedas = $filtros['monedas'];
        $categorias = $filtros['categorias'];

        return view('cotizacion.catalogos.productos.index', compact('monedas', 'categorias'));
    }

    /**
     * Muestra el formulario de alta de producto.
     *
     * @return View Vista de creación con monedas y categorías.
     */
    public function create(): View
    {
        $datos = $this->productoService->datosFormulario();
        $monedas = $datos['monedas'];
        $categorias = $datos['categorias'];

        return view('cotizacion.catalogos.productos.create', compact('monedas', 'categorias'));
    }

    /**
     * Registra un producto y opcionalmente sube su foto.
     *
     * @param StoreProductoRequest $request Datos validados del producto.
     * @return JsonResponse Mensaje de creación o error.
     */
    public function store(StoreProductoRequest $request): JsonResponse
    {
        try {
            $this->productoService->crear($request->validated(), $request->file('foto'));

            return response()->json(["message" => $this->msg_create]);
        } catch (\Exception $error) {
            return response()->json(["message" => $this->msg_error, "details" => $error->getMessage()], 400);
        }
    }

    /**
     * Muestra el formulario de edición de un producto.
     *
     * @param Producto $Producto Producto a editar.
     * @return View Vista de edición con monedas y categorías.
     */
    public function edit(Producto $Producto): View
    {
        $datos = $this->productoService->datosFormulario();
        $monedas = $datos['monedas'];
        $categorias = $datos['categorias'];

        return view('cotizacion.catalogos.productos.edit', compact('Producto', 'monedas', 'categorias'));
    }

    /**
     * Actualiza un producto y opcionalmente reemplaza su foto.
     *
     * @param UpdateProductoRequest $request Datos validados.
     * @param Producto $Producto Producto a actualizar.
     * @return JsonResponse Mensaje de actualización o error.
     */
    public function update(UpdateProductoRequest $request, Producto $Producto): JsonResponse
    {
        try {
            $this->productoService->actualizar($Producto, $request->validated(), $request->file('foto'));

            return response()->json(["message" => $this->msg_update]);
        } catch (\Exception $error) {
            return response()->json(["message" => $this->msg_error, "details" => $error->getMessage()], 400);
        }
    }

    /**
     * Elimina un producto del catálogo.
     *
     * @param Producto $Producto Producto a eliminar.
     * @return JsonResponse Mensaje de eliminación o error.
     */
    public function destroy(Producto $Producto): JsonResponse
    {
        try {
            $this->productoService->eliminar($Producto);

            return response()->json(["message" => $this->msg_delete]);
        } catch (\Exception $error) {
            return response()->json(["message" => $this->msg_error, "details" => $error->getMessage()], 400);
        }
    }
}
