<?php

namespace App\Services\Cotizaciones;

use App\Models\Cotizaciones\Producto;
use App\Models\Cotizaciones\ProductoInicial;
use Illuminate\Support\Collection;
use RuntimeException;

/**
 * Gestiona los productos iniciales que se agregan al crear una cotización.
 *
 * Lista, obtiene productos elegibles, crea y elimina registros.
 */
class ProductoInicialService
{
    /**
     * Lista productos iniciales con producto, categoría y moneda.
     *
     * @return Collection<int, ProductoInicial>
     */
    public function listar(): Collection
    {
        return ProductoInicial::with('producto.categoria', 'producto.moneda')->get();
    }

    /**
     * Obtiene productos tipo 3 aún no registrados como iniciales.
     *
     * @return Collection<int, Producto>
     */
    public function productosDisponibles(): Collection
    {
        return Producto::query()
            ->tipoProductoId(3)
            ->whereNotIn('id', ProductoInicial::pluck('producto_id'))
            ->get();
    }

    /**
     * Registra un producto como inicial.
     *
     * @param array<string, mixed> $datos Campos validados.
     * @return ProductoInicial Registro creado.
     *
     * @throws RuntimeException Si no se pudo crear.
     */
    public function crear(array $datos): ProductoInicial
    {
        $registro = ProductoInicial::create($datos);

        if (!$registro) {
            throw new RuntimeException('Hubo un problema al momento de realizar la operación');
        }

        return $registro;
    }

    /**
     * Elimina un producto inicial.
     *
     * @param ProductoInicial $productoInicial Registro a eliminar.
     * @return void
     *
     * @throws RuntimeException Si falla la eliminación.
     */
    public function eliminar(ProductoInicial $productoInicial): void
    {
        if (!$productoInicial->delete()) {
            throw new RuntimeException('Hubo un problema al momento de realizar la operación');
        }
    }
}
