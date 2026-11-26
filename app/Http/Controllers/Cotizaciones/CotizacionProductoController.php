<?php

namespace App\Http\Controllers\Cotizaciones;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cotizaciones\StoreCotizacionProductoRequest;
use App\Http\Requests\Cotizaciones\UpdateCotizacionProductoRequest;
use App\Models\Cotizaciones\Cotizacion;
use App\Models\Cotizaciones\CotizacionProducto;
use App\Services\Cotizaciones\CotizacionProductoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;

/**
 * Orquesta el CRUD HTTP de productos dentro de una cotización.
 *
 * Delega validación a Form Requests y la lógica a CotizacionProductoService.
 */
class CotizacionProductoController extends Controller
{
    /**
     * Inyecta el servicio de productos de cotización.
     *
     * @param CotizacionProductoService $productoService Servicio de negocio del recurso.
     */
    public function __construct(
        protected CotizacionProductoService $productoService
    ) {}

    /**
     * Muestra el formulario para agregar un producto a la cotización activa.
     *
     * Carga la cotización en sesión y los productos aún no cotizados
     * (excluye paneles e inversores) con precio calculado.
     *
     * @return View Vista de alta de producto cotizado.
     */
    public function create(): View
    {
        $cotizacion = Cotizacion::with('cliente')->findOrFail(session('cotizacion_id'));
        $productos = $this->productoService->productosDisponiblesParaAlta($cotizacion);

        return view('cotizacion.create', compact('productos', 'cotizacion'));
    }

    /**
     * Registra un producto nuevo en la cotización.
     *
     * Valida unicidad por cotización y persiste cantidad y precio unitario.
     *
     * @param StoreCotizacionProductoRequest $request Datos validados del producto.
     * @return JsonResponse Mensaje de creación o error.
     */
    public function store(StoreCotizacionProductoRequest $request): JsonResponse
    {
        try {
            $this->productoService->crear($request->validated());

            return response()->json(["message" => $this->msg_create]);
        } catch (\Exception $error) {
            return response()->json(["message" => $this->msg_error, "details" => $error->getMessage()], 400);
        }
    }

    /**
     * Muestra el formulario de edición de un producto cotizado.
     *
     * @param CotizacionProducto $Producto Línea de cotización (route model binding).
     * @return View Vista de edición con catálogo de productos.
     */
    public function edit(CotizacionProducto $Producto): View
    {
        $datos = $this->productoService->datosEdicion($Producto);
        $producto_cotizado = $datos['producto_cotizado'];
        $productos = $datos['productos'];

        return view('cotizacion.edit', compact('producto_cotizado', 'productos'));
    }

    /**
     * Actualiza un producto cotizado y sincroniza paneles relacionados.
     *
     * Requiere cotización activa en sesión; aplica cambios validados
     * y sincroniza productos ligados a cantidad de paneles.
     *
     * @param UpdateCotizacionProductoRequest $request Datos validados.
     * @param CotizacionProducto $Producto Línea a actualizar.
     * @return JsonResponse Mensaje de actualización o error.
     */
    public function update(UpdateCotizacionProductoRequest $request, CotizacionProducto $Producto): JsonResponse
    {
        try {
            $this->productoService->actualizar($Producto, $request->validated());

            return response()->json(["message" => $this->msg_update]);
        } catch (RuntimeException $error) {
            return response()->json([
                "message" => $this->msg_error,
                "details" => $error->getMessage(),
            ], $error->getMessage() === 'No existe una cotización activa en la sesión.' ? 500 : 400);
        } catch (\Exception $error) {
            return response()->json(["message" => $this->msg_error, "details" => $error->getMessage()], 400);
        }
    }

    /**
     * Elimina un producto de la cotización.
     *
     * @param CotizacionProducto $Producto Línea a eliminar.
     * @return JsonResponse Mensaje de eliminación o error.
     */
    public function destroy(CotizacionProducto $Producto): JsonResponse
    {
        try {
            $this->productoService->eliminar($Producto);

            return response()->json(["message" => $this->msg_delete]);
        } catch (\Exception $error) {
            return response()->json(["message" => $this->msg_error, "details" => $error->getMessage()], 400);
        }
    }

    /**
     * Recalcula paneles e inversores de la cotización en sesión.
     *
     * Puede forzar selección automática de inversor; responde con la ruta
     * al index de cotizaciones.
     *
     * @param Request $request Puede incluir calculo_automatico (bool).
     * @return JsonResponse|array Ruta next en JSON, o arreglo de error.
     */
    public function recalcularPanelesInversores(Request $request): JsonResponse|array
    {
        try {
            $this->productoService->recalcularDesdeSesion(
                (bool) ($request->calculo_automatico ?? false)
            );

            return response()->json(["next" => route('cotizaciones.index')]);
        } catch (\Exception $error) {
            return [
                'status' => 500,
                'message' => 'Upps... hubo un problema al momento de realizar el proceso',
                'details' => $error->getMessage(),
            ];
        }
    }
}
