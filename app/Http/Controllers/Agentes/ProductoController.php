<?php

namespace App\Http\Controllers\Agentes;

use App\Http\Controllers\Agentes\Concerns\ResolvesAgentLookups;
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
    use ResolvesAgentLookups;

    public function __construct(
        protected ProductoService $productoService
    ) {}

    /**
     * Lista productos con filtros, sort, fechas y limit.
     */
    public function index(Request $request): JsonResponse
    {
        $filtros = $request->query();
        $productos = $this->productoService->buscarParaAgente($filtros);

        $data = ProductoResource::collection($productos);
        $this->logAgentIo(__METHOD__, $filtros, $data);

        return $this->agentSuccess($data);
    }

    /**
     * Detalle de un producto.
     */
    public function show(Producto $producto): JsonResponse
    {
        $producto->load(['categoria.tipoProducto', 'moneda']);
        $data = new ProductoResource($producto);
        $this->logAgentIo(__METHOD__, ['producto_id' => $producto->id], $data);

        return $this->agentSuccess($data);
    }

    /**
     * Crea un producto (categoria/moneda por id o buscar_*).
     */
    public function store(StoreProductoRequest $request): JsonResponse
    {
        $payload = $request->validated();

        try {
            $datos = $this->exceptLookupKeys($payload);
            $datos['categoria_id'] = $this->productoService->resolverCategoriaId($payload);
            $datos['moneda_id'] = $this->productoService->resolverMonedaId($payload);

            $producto = $this->productoService->crear($datos);
            $producto->load(['categoria.tipoProducto', 'moneda']);
            $data = new ProductoResource($producto);
            $this->logAgentIo(__METHOD__, $payload, $data);

            return $this->agentSuccess(
                $data,
                'Producto creado correctamente',
                201
            );
        } catch (\Throwable $e) {
            if ($response = $this->agentExceptionResponse($e)) {
                $this->logAgentIo(__METHOD__, $payload, ['error' => $e->getMessage()]);

                return $response;
            }

            $this->logAgentIo(__METHOD__, $payload, ['error' => $e->getMessage()]);

            return $this->agentError('No se pudo crear el producto', $e->getMessage());
        }
    }

    /**
     * Actualiza un producto por ID de ruta o criterios buscar_*.
     */
    public function update(UpdateProductoRequest $request, ?Producto $producto = null): JsonResponse
    {
        $payload = $request->validated();

        try {
            $producto ??= $this->productoService->resolverUnicoParaAgente(
                $this->extractLookupCriteria($payload, [
                    'id',
                    'buscar_producto',
                    'buscar_marca',
                ])
            );

            $datos = $this->exceptLookupKeys($payload);
            unset($datos['id']);

            if (array_key_exists('buscar_categoria', $payload) || array_key_exists('categoria_id', $payload)) {
                $categoriaId = $this->productoService->resolverCategoriaId($payload);
                if ($categoriaId !== null) {
                    $datos['categoria_id'] = $categoriaId;
                }
            }

            if (array_key_exists('buscar_moneda', $payload) || array_key_exists('moneda_id', $payload)) {
                $monedaId = $this->productoService->resolverMonedaId($payload);
                if ($monedaId !== null) {
                    $datos['moneda_id'] = $monedaId;
                }
            }

            $this->productoService->actualizar($producto, $datos);
            $data = new ProductoResource($producto->fresh(['categoria.tipoProducto', 'moneda']));
            $this->logAgentIo(__METHOD__, [
                'producto_id' => $producto->id,
                ...$payload,
            ], $data);

            return $this->agentSuccess(
                $data,
                'Producto actualizado correctamente'
            );
        } catch (\Throwable $e) {
            if ($response = $this->agentExceptionResponse($e)) {
                $this->logAgentIo(__METHOD__, $payload, ['error' => $e->getMessage()]);

                return $response;
            }

            $this->logAgentIo(__METHOD__, $payload, ['error' => $e->getMessage()]);

            return $this->agentError('No se pudo actualizar el producto', $e->getMessage());
        }
    }

    /**
     * Elimina (soft delete) un producto por ID o criterios buscar_*.
     */
    public function destroy(Request $request, ?Producto $producto = null): JsonResponse
    {
        $payload = $request->all();

        try {
            $producto ??= $this->productoService->resolverUnicoParaAgente(
                $this->extractLookupCriteria($payload, [
                    'id',
                    'buscar_producto',
                    'buscar_marca',
                ])
            );

            $logPayload = ['producto_id' => $producto->id, ...$payload];
            $this->productoService->eliminar($producto);
            $this->logAgentIo(__METHOD__, $logPayload, null);

            return $this->agentSuccess(null, 'Producto eliminado correctamente');
        } catch (\Throwable $e) {
            if ($response = $this->agentExceptionResponse($e)) {
                $this->logAgentIo(__METHOD__, $payload, ['error' => $e->getMessage()]);

                return $response;
            }

            $this->logAgentIo(__METHOD__, $payload, ['error' => $e->getMessage()]);

            return $this->agentError('No se pudo eliminar el producto', $e->getMessage());
        }
    }
}
