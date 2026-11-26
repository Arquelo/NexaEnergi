<?php

namespace App\Services\Cotizaciones;

use App\Models\Cotizaciones\Cotizacion;
use App\Models\Cotizaciones\CotizacionProducto;
use App\Models\Cotizaciones\Producto;
use Illuminate\Support\Collection;
use RuntimeException;

/**
 * Gestiona productos asociados a una cotización.
 *
 * Incluye alta/edición/baja, datos para formularios y recálculo
 * de dimensionamiento paneles/inversores vía CotizacionCalculoService.
 */
class CotizacionProductoService
{
    /**
     * Inyecta el servicio de cálculos de dimensionamiento.
     *
     * @param CotizacionCalculoService $calculoService Cálculo de paneles e inversores.
     */
    public function __construct(
        protected CotizacionCalculoService $calculoService
    ) {}

    /**
     * Obtiene productos disponibles para agregar a la cotización activa.
     *
     * Excluye productos ya cotizados y paneles/inversores (tipos 1 y 2);
     * adjunta precio final según descuento del cliente.
     *
     * @param Cotizacion $cotizacion Cotización activa con cliente cargado.
     * @return Collection<int, Producto> Productos elegibles con atributo precio.
     */
    public function productosDisponiblesParaAlta(Cotizacion $cotizacion): Collection
    {
        $productosCotizados = CotizacionProducto::where('cotizacion_id', $cotizacion->id)
            ->pluck('producto_id');

        $productos = Producto::whereNotIn('id', $productosCotizados)
            ->whereRelation('categoria', 'tipo_producto_id', '!=', 1)
            ->whereRelation('categoria', 'tipo_producto_id', '!=', 2)
            ->get();

        foreach ($productos as $producto) {
            $producto->precio = $producto->calcularPrecioCotizacion($cotizacion->cliente);
        }

        return $productos;
    }

    /**
     * Crea un producto cotizado con los datos validados.
     *
     * @param array<string, mixed> $datos Campos validados (producto_id, cotizacion_id, etc.).
     * @return CotizacionProducto Registro creado.
     *
     * @throws RuntimeException Si no se pudo crear el registro.
     */
    public function crear(array $datos): CotizacionProducto
    {
        $producto = CotizacionProducto::create($datos);

        if (!$producto) {
            throw new RuntimeException('Hubo un problema al momento de realizar la operación');
        }

        return $producto;
    }

    /**
     * Carga el producto cotizado con su catálogo para la vista de edición.
     *
     * @param CotizacionProducto $productoCotizado Línea de cotización a editar.
     * @return array{producto_cotizado: CotizacionProducto, productos: Collection<int, Producto>}
     */
    public function datosEdicion(CotizacionProducto $productoCotizado): array
    {
        return [
            'producto_cotizado' => $productoCotizado->load('productos'),
            'productos' => Producto::all(),
        ];
    }

    /**
     * Actualiza un producto cotizado y sincroniza cantidades ligadas a paneles.
     *
     * Requiere cotización activa en sesión con relaciones necesarias.
     *
     * @param CotizacionProducto $productoCotizado Línea a actualizar.
     * @param array<string, mixed> $datos Campos validados.
     * @return void
     *
     * @throws RuntimeException Si no hay sesión o falla el update.
     */
    public function actualizar(CotizacionProducto $productoCotizado, array $datos): void
    {
        $cotizacion = Cotizacion::with(
            'cliente',
            'productos.productos.categoria',
            'productos.productos.productoInicial'
        )->id(session('cotizacion_id'))->first();

        if (!$cotizacion) {
            throw new RuntimeException('No existe una cotización activa en la sesión.');
        }

        if (!$productoCotizado->update($datos)) {
            throw new RuntimeException('Hubo un problema al momento de realizar la operación');
        }

        $this->sincronizarProductosPaneles($cotizacion);
    }

    /**
     * Elimina un producto de la cotización.
     *
     * @param CotizacionProducto $productoCotizado Línea a eliminar.
     * @return void
     *
     * @throws RuntimeException Si no se pudo eliminar.
     */
    public function eliminar(CotizacionProducto $productoCotizado): void
    {
        if (!$productoCotizado->delete()) {
            throw new RuntimeException('Hubo un problema al momento de realizar la operación');
        }
    }

    /**
     * Recalcula paneles e inversores de la cotización en sesión.
     *
     * Puede forzar selección automática de inversor y sincroniza productos
     * que dependen de la cantidad de paneles.
     *
     * @param bool $calculoAutomatico Si true, fuerza inversor automático.
     * @return void
     */
    public function recalcularDesdeSesion(bool $calculoAutomatico = false): void
    {
        $cotizacion = Cotizacion::findOrFail(session('cotizacion_id'));
        $this->aplicarRecalculo($cotizacion, $calculoAutomatico);
    }

    /**
     * Recalcula paneles e inversores para una cotización por ID.
     *
     * Usado tras registrar inversor u otros flujos internos.
     *
     * @param int $cotizacionId ID de la cotización.
     * @return array{status: int, message: string, details?: string}
     */
    public function recalcular(int $cotizacionId): array
    {
        try {
            $cotizacion = Cotizacion::findOrFail($cotizacionId);
            $this->aplicarRecalculo($cotizacion, false);

            return ['status' => 200, 'message' => 'Paneles - inversores actualizados'];
        } catch (\Exception $error) {
            return [
                'status' => 500,
                'message' => 'Upps... hubo un problema al momento de realizar el proceso',
                'details' => $error->getMessage(),
            ];
        }
    }

    /**
     * Aplica el recálculo de dimensionamiento y sincroniza productos.
     *
     * @param Cotizacion $cotizacion Cotización objetivo.
     * @param bool $calculoAutomatico Si fuerza selección automática de inversor.
     * @return void
     */
    protected function aplicarRecalculo(Cotizacion $cotizacion, bool $calculoAutomatico): void
    {
        $panelesInversores = $this->calculoService->calcularPanelesInversores(
            $cotizacion->id,
            $calculoAutomatico
        );

        CotizacionProducto::findOrFail($panelesInversores['panel_cotizacion_id'])
            ->update(['cantidad' => $panelesInversores['cantidad_paneles']]);
        CotizacionProducto::findOrFail($panelesInversores['inversor_cotizacion_id'])
            ->update(['cantidad' => $panelesInversores['cantidad_inversores']]);

        $cotizacion->refresh();
        $this->sincronizarProductosPaneles($cotizacion);
    }

    /**
     * Registra o actualiza un producto en una cotización.
     *
     * Para paneles/inversores elimina duplicados del mismo tipo; si el producto
     * ya existe actualiza cantidad/precio; si no, crea la línea.
     *
     * @param int $cotizacionId ID de la cotización.
     * @param int $productoId ID del producto de catálogo.
     * @param int|float $cantidad Cantidad a registrar.
     * @param int|null $tipoProductoId Tipo esperado (1 panel, 2 inversor, etc.).
     * @return CotizacionProducto|false Línea resultante, o false si faltan datos.
     */
    public function registrarProducto(
        int $cotizacionId,
        int $productoId,
        $cantidad = 1,
        ?int $tipoProductoId = null
    ): CotizacionProducto|false {
        $producto = Producto::query()
            ->id($productoId)
            ->tipoProductoId($tipoProductoId)
            ->first();

        if (!$producto) {
            return false;
        }

        $cotizacion = Cotizacion::with(
            'cliente',
            'productos.productos.categoria',
            'productos.productos.productoInicial'
        )->find($cotizacionId);

        if (!$cotizacion) {
            return false;
        }

        $this->eliminarDuplicadosCotizacion($cotizacion, $tipoProductoId);

        $actualizado = $this->actualizarProductoExistente($cotizacion, $producto, $cantidad);
        if ($actualizado) {
            return $actualizado;
        }

        $precio = $producto->calcularPrecioCotizacion($cotizacion->cliente);

        return CotizacionProducto::create([
            'cotizacion_id' => $cotizacionId,
            'producto_id' => $productoId,
            'cantidad' => $cantidad,
            'precio_unitario' => $precio,
        ]);
    }

    /**
     * Sincroniza cantidades de servicios con la cantidad de paneles.
     *
     * Solo actualiza productos tipo servicio (3) con sincroniza_con_paneles = true.
     *
     * @param Cotizacion $cotizacion Cotización con productos cargados o consultables.
     * @return bool True si sincronizó; false si no hay paneles o servicios.
     */
    public function sincronizarProductosPaneles(Cotizacion $cotizacion): bool
    {
        $panelCotizado = $cotizacion->productos()
            ->tipoProductoId(1)
            ->first();

        if (!$panelCotizado) {
            return false;
        }

        $cantidadPaneles = $panelCotizado->cantidad;

        $servicios = $cotizacion->productos()
            ->tipoProductoId(3)
            ->whereRelation('productos.productoInicial', 'sincroniza_con_paneles', true)
            ->get();

        if ($servicios->isEmpty()) {
            return false;
        }

        foreach ($servicios as $servicio) {
            $servicio->update(['cantidad' => $cantidadPaneles]);
        }

        return true;
    }

    /**
     * Elimina el producto del mismo tipo (panel/inversor) ya cotizado.
     *
     * No aplica a tipos 3/4 ni cuando no se indica tipo.
     *
     * @param Cotizacion $cotizacion Cotización objetivo.
     * @param int|null $tipoProductoId Tipo de producto a deduplicar.
     * @return bool True si eliminó un duplicado; false si no aplicaba.
     */
    protected function eliminarDuplicadosCotizacion(Cotizacion $cotizacion, ?int $tipoProductoId): bool
    {
        if ($tipoProductoId == 3 || $tipoProductoId == 4 || !$tipoProductoId) {
            return false;
        }

        $productoCotizacion = CotizacionProducto::with('productos.categoria')
            ->cotizacionId($cotizacion)
            ->tipoProductoId($tipoProductoId)
            ->first();

        if (!$productoCotizacion) {
            return false;
        }

        return (bool) $productoCotizacion->delete();
    }

    /**
     * Actualiza cantidad y precio si el producto ya está en la cotización.
     *
     * @param Cotizacion $cotizacion Cotización con cliente.
     * @param Producto $producto Producto de catálogo.
     * @param int|float|null $cantidad Nueva cantidad.
     * @return CotizacionProducto|false Línea actualizada, o false si no existía.
     */
    protected function actualizarProductoExistente(
        Cotizacion $cotizacion,
        Producto $producto,
        $cantidad = null
    ): CotizacionProducto|false {
        $cotizacionProducto = CotizacionProducto::query()
            ->cotizacionId($cotizacion)
            ->productoId($producto)
            ->first();

        if (!$cotizacionProducto) {
            return false;
        }

        $precio = $producto->calcularPrecioCotizacion($cotizacion->cliente);
        $cotizacionProducto->update([
            'cantidad' => $cantidad,
            'precio_unitario' => $precio,
        ]);

        return $cotizacionProducto;
    }
}
