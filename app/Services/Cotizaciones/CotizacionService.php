<?php

namespace App\Services\Cotizaciones;

use App\Models\Cotizaciones\Categoria;
use App\Models\Cotizaciones\Cotizacion;
use App\Models\Cotizaciones\CotizacionProducto;
use App\Models\Cotizaciones\Producto;
use App\Models\Cotizaciones\ProductoInicial;
use Illuminate\Support\Collection;
use RuntimeException;

/**
 * Orquesta el flujo de negocio de una cotización.
 *
 * Cubre creación, sesión activa, selección de panel/inversor,
 * listados de productos, asignación de servicios y finalización.
 */
class CotizacionService
{
    /**
     * Inyecta los servicios de productos y servicios cotizados.
     *
     * @param CotizacionProductoService $productoService Alta/recálculo de productos de cotización.
     * @param CotizacionServicioService $servicioService Asignación y gestión de servicios cotizados.
     */
    public function __construct(
        protected CotizacionProductoService $productoService,
        protected CotizacionServicioService $servicioService
    ) {}

    /**
     * Obtiene la cotización activa desde sesión.
     *
     * @return Cotizacion|null Cotización con cliente, o null si no hay sesión válida.
     */
    public function obtenerActiva(): ?Cotizacion
    {
        $cotizacionId = session('cotizacion_id');

        if (!$cotizacionId) {
            return null;
        }

        return Cotizacion::with('cliente')->find($cotizacionId);
    }

    /**
     * Crea la cotización, productos iniciales y servicios por defecto.
     *
     * Si la tarifa es empresarial (tipo 2), asigna todos los servicios del catálogo;
     * si es residencial (tipo 1), no asigna servicios.
     *
     * @param array<string, mixed> $datos Campos validados de la cotización.
     * @return Cotizacion Cotización creada y activa en sesión.
     *
     * @throws RuntimeException Si no se pudo crear el registro.
     */
    public function crear(array $datos): Cotizacion
    {
        $datos['consumo'] = json_encode($datos['consumo']);

        $cotizacion = Cotizacion::create($datos);

        if (!$cotizacion) {
            throw new RuntimeException('Hubo un error al crear el registro');
        }

        foreach (ProductoInicial::all() as $producto_inicial) {
            $this->productoService->registrarProducto($cotizacion->id, $producto_inicial->producto_id);
        }

        $this->servicioService->asignarPorDefecto($cotizacion);

        session(['cotizacion_id' => $cotizacion->id]);

        return $cotizacion;
    }

    public function productosParaSeleccion(Cotizacion $cotizacion, int $tipoProductoId): Collection
    {
        $productos = Producto::with('categoria.tipoProducto', 'moneda')
            ->whereRelation('categoria.tipoProducto', 'id', (string) $tipoProductoId)
            ->get();

        foreach ($productos as $producto) {
            $producto->setAttribute('precio_final', $producto->calcularPrecioCotizacion($cotizacion->cliente));
            $producto->setAttribute('precio_actual', $producto->calcularPrecio());
            $producto->setAttribute('descuento_activo', $cotizacion->cliente->descuento);
        }

        return $productos;
    }

    public function registrarPanel(int $cotizacionId, int $productoId): CotizacionProducto
    {
        $cotizacionProducto = $this->productoService->registrarProducto($cotizacionId, $productoId, 1, 1);

        if (!$cotizacionProducto) {
            throw new RuntimeException('No se pudo registrar el producto en la cotización');
        }

        return $cotizacionProducto;
    }

    /**
     * Registra el inversor, recalcula dimensionamiento y sincroniza productos.
     *
     * @param Cotizacion $cotizacion Cotización activa con relaciones cargadas.
     * @param int $productoId ID del producto inversor.
     * @return CotizacionProducto Línea de cotización del inversor.
     *
     * @throws RuntimeException Si no se pudo registrar el producto.
     */
    public function registrarInversor(Cotizacion $cotizacion, int $productoId): CotizacionProducto
    {
        $cotizacionProducto = $this->productoService->registrarProducto($cotizacion->id, $productoId, 1, 2);

        if (!$cotizacionProducto) {
            throw new RuntimeException('No se pudo registrar el producto en la cotización');
        }

        $this->productoService->recalcular($cotizacion->id);

        return $cotizacionProducto;
    }

    public function cotizacionParaInversor(): ?Cotizacion
    {
        return Cotizacion::with(
            'cliente',
            'productos.productos.categoria',
            'productos.productos.productoInicial'
        )->find(session('cotizacion_id'));
    }

    public function productosGestion(int $cotizacionId): Collection
    {
        return CotizacionProducto::with('productos')
            ->cotizacionId($cotizacionId)
            ->ordenadoPorJerarquia()
            ->get();
    }

    public function productosEdicion(?string $producto = null, $categoriaId = null): Collection
    {
        return CotizacionProducto::with('productos.categoria')
            ->cotizacionId(session('cotizacion_id'))
            ->producto($producto)
            ->categoriaId($categoriaId)
            ->get();
    }

    public function categorias(): Collection
    {
        return Categoria::all();
    }

    public function finalizar(Cotizacion $cotizacion): void
    {
        if (!$cotizacion->update(['status_id' => 2])) {
            throw new RuntimeException('Hubo un problema al momento de realizar la operación');
        }

        session()->forget('cotizacion_id');
    }
}
