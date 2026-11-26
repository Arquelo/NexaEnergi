<?php

namespace App\Http\Controllers\Cotizaciones;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cotizaciones\StoreCategoriaRequest;
use App\Http\Requests\Cotizaciones\UpdateCategoriaRequest;
use App\Http\Resources\Cotizaciones\CategoriaResource;
use App\Models\Cotizaciones\Categoria;
use App\Services\Cotizaciones\CategoriaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Orquesta el catálogo HTTP de categorías de producto.
 *
 * Delega listado/CRUD a CategoriaService; usa CategoriaResource en JSON.
 */
class CatCategoriaController extends Controller
{
    /**
     * Inyecta el servicio de categorías.
     *
     * @param CategoriaService $categoriaService Servicio de negocio del catálogo.
     */
    public function __construct(
        protected CategoriaService $categoriaService
    ) {}

    /**
     * Lista categorías con filtros o muestra el índice.
     *
     * En JSON filtra por tipo_producto_id/categoria; en HTML carga tipos.
     *
     * @param Request $request Puede incluir filtros y expectsJson.
     * @return View|JsonResponse Vista del catálogo o JSON de categorías.
     */
    public function index(Request $request): View|JsonResponse
    {
        if ($request->expectsJson()) {
            $data = $this->categoriaService->listar(
                $request->tipo_producto_id,
                $request->categoria
            );

            return response()->json(['data' => CategoriaResource::collection($data)]);
        }

        $tipos = $this->categoriaService->tiposProducto();

        return view('cotizacion.catalogos.categorias.index', compact('tipos'));
    }

    /**
     * Muestra el formulario de alta de categoría.
     *
     * @return View Vista de creación con tipos de producto.
     */
    public function create(): View
    {
        $tipo_productos = $this->categoriaService->tiposProducto();

        return view('cotizacion.catalogos.categorias.create', compact('tipo_productos'));
    }

    /**
     * Registra una nueva categoría.
     *
     * @param StoreCategoriaRequest $request Datos validados.
     * @return JsonResponse Mensaje de creación o error.
     */
    public function store(StoreCategoriaRequest $request): JsonResponse
    {
        try {
            $this->categoriaService->crear($request->validated());

            return response()->json(["message" => $this->msg_create]);
        } catch (\Exception $error) {
            return response()->json(["message" => $this->msg_error, "details" => $error->getMessage()], 400);
        }
    }

    /**
     * Muestra el formulario de edición de una categoría.
     *
     * @param Categoria $Categoría Categoría a editar (route model binding).
     * @return View Vista de edición con tipos de producto.
     */
    public function edit(Categoria $Categoría): View
    {
        $tipo_productos = $this->categoriaService->tiposProducto();

        return view('cotizacion.catalogos.categorias.edit', compact('Categoría', 'tipo_productos'));
    }

    /**
     * Actualiza una categoría existente.
     *
     * @param UpdateCategoriaRequest $request Datos validados.
     * @param Categoria $Categoría Categoría a actualizar.
     * @return JsonResponse Mensaje de actualización o error.
     */
    public function update(UpdateCategoriaRequest $request, Categoria $Categoría): JsonResponse
    {
        try {
            $this->categoriaService->actualizar($Categoría, $request->validated());

            return response()->json(["message" => $this->msg_update]);
        } catch (\Exception $error) {
            return response()->json(["message" => $this->msg_error, "details" => $error->getMessage()], 400);
        }
    }

    /**
     * Elimina una categoría.
     *
     * @param Categoria $Categoría Categoría a eliminar.
     * @return JsonResponse Mensaje de eliminación o error.
     */
    public function destroy(Categoria $Categoría): JsonResponse
    {
        try {
            $this->categoriaService->eliminar($Categoría);

            return response()->json(["message" => $this->msg_delete]);
        } catch (\Exception $error) {
            return response()->json(["message" => $this->msg_error, "details" => $error->getMessage()], 400);
        }
    }
}
