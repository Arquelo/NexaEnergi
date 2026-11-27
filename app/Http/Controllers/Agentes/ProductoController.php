<?php

namespace App\Http\Controllers\Agentes;

use App\Http\Controllers\Agentes\Concerns\RespondsAsAgent;
use App\Http\Controllers\Controller;
use App\Http\Requests\Agentes\StoreProductoRequest;
use App\Http\Requests\Agentes\UpdateProductoRequest;
use App\Http\Resources\Agentes\ProductoResource;
use App\Models\Cotizaciones\Producto;
use App\Services\Cotizaciones\ProductoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API de productos/artículos para el agente externo.
 */
class ProductoController extends Controller
{
    use RespondsAsAgent;

    public function __construct(
        protected ProductoService $productoService
    ) {}

    /**
     * Lista productos. Filtros: producto, caracteristicas, marca, categoria_id, moneda_id, tipo_producto_id.
     */
    public function index(Request $request): JsonResponse
    {
        $productos = $this->productoService->listar(
            $request->query('producto'),
            $request->query('caracteristicas'),
            $request->query('marca'),
            $request->query('categoria_id'),
            $request->query('moneda_id')
        );

        if ($request->filled('tipo_producto_id')) {
            $tipoId = (string) $request->query('tipo_producto_id');
            $productos = $productos->filter(
                fn (Producto $producto) => (string) ($producto->categoria?->tipo_producto_id) === $tipoId
            )->values();
        }

        $productos->loadMissing(['categoria.tipoProducto', 'moneda']);

        return $this->agentSuccess(ProductoResource::collection($productos));
    }

    /**
     * Detalle de un producto.
     */
    public function show(Producto $producto): JsonResponse
    {
        $producto->load(['categoria.tipoProducto', 'moneda']);

        return $this->agentSuccess(new ProductoResource($producto));
    }

    /**
     * Crea un producto.
     */
    public function store(StoreProductoRequest $request): JsonResponse
    {
        try {
            $producto = $this->productoService->crear($request->validated());
            $producto->load(['categoria.tipoProducto', 'moneda']);

            return $this->agentSuccess(
                new ProductoResource($producto),
                'Producto creado correctamente',
                201
            );
        } catch (\Throwable $e) {
            return $this->agentError('No se pudo crear el producto', $e->getMessage());
        }
    }

    /**
     * Actualiza un producto.
     */
    public function update(UpdateProductoRequest $request, Producto $producto): JsonResponse
    {
        try {
            $this->productoService->actualizar($producto, $request->validated());
            $producto->load(['categoria.tipoProducto', 'moneda']);

            return $this->agentSuccess(
                new ProductoResource($producto->fresh(['categoria.tipoProducto', 'moneda'])),
                'Producto actualizado correctamente'
            );
        } catch (\Throwable $e) {
            return $this->agentError('No se pudo actualizar el producto', $e->getMessage());
        }
    }

    /**
     * Elimina (soft delete) un producto.
     */
    public function destroy(Producto $producto): JsonResponse
    {
        try {
            $this->productoService->eliminar($producto);

            return $this->agentSuccess(null, 'Producto eliminado correctamente');
        } catch (\Throwable $e) {
            return $this->agentError('No se pudo eliminar el producto', $e->getMessage());
        }
    }
}
