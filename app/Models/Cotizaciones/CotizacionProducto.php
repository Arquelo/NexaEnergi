<?php

namespace App\Models\Cotizaciones;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modelo Eloquent de productos incluidos en una cotización.
 *
 * Persiste líneas de cotización, relaciones y scopes de filtrado/ordenamiento.
 * El registro/sincronización de negocio vive en CotizacionProductoService.
 */
class CotizacionProducto extends Model
{
    use HasFactory;

    protected $table = 'cot_cotizacion_productos';
    protected $guarded = [];

    protected $casts = [
        'cantidad' => 'float',
        'precio_unitario' => 'float',
    ];

    /**
     * Ordena las líneas por el campo orden del producto del catálogo.
     *
     * Los productos sin orden van al final; el resto asciende por orden.
     *
     * @param Builder $query Query base de CotizacionProducto.
     * @return Builder Query con join y orderBy aplicados.
     */
    public function scopeOrdenadoPorJerarquia(Builder $query): Builder
    {
        $productosTable = (new Producto())->getTable();
        $cotizacionProductosTable = $this->getTable();

        return $query->join($productosTable, "{$cotizacionProductosTable}.producto_id", '=', "{$productosTable}.id")
            ->orderByRaw("CASE WHEN {$productosTable}.orden IS NULL THEN 1 ELSE 0 END")
            ->orderBy("{$productosTable}.orden", 'asc')
            ->select("{$cotizacionProductosTable}.*");
    }

    /**
     * Filtra por nombre del producto de catálogo (relación productos).
     *
     * Si $producto es null o cadena vacía, no altera la consulta.
     *
     * @param Builder $query Consulta base.
     * @param string|null $producto Texto a buscar en productos.producto.
     * @return Builder
     */
    public function scopeProducto(Builder $query, ?string $producto = null): Builder
    {
        if ($producto === null || $producto === '') {
            return $query;
        }

        return $query->whereRelation('productos', 'producto', 'like', '%' . $producto . '%');
    }

    /**
     * Filtra por categoría del producto de catálogo.
     *
     * Si $categoriaId es null o cadena vacía, no altera la consulta.
     *
     * @param Builder $query Consulta base.
     * @param mixed $categoriaId ID de categoría.
     * @return Builder
     */
    public function scopeCategoriaId(Builder $query, $categoriaId = null): Builder
    {
        if ($categoriaId === null || $categoriaId === '') {
            return $query;
        }

        return $query->whereRelation('productos', 'categoria_id', $categoriaId);
    }

    /**
     * Filtra por tipo de producto a través de productos.categoria.
     *
     * Si $tipoProductoId es null o cadena vacía, no altera la consulta.
     *
     * @param Builder $query Consulta base.
     * @param mixed $tipoProductoId ID de tipo de producto.
     * @return Builder
     */
    public function scopeTipoProductoId(Builder $query, $tipoProductoId = null): Builder
    {
        if ($tipoProductoId === null || $tipoProductoId === '') {
            return $query;
        }

        return $query->whereRelation('productos.categoria', 'tipo_producto_id', $tipoProductoId);
    }

    /**
     * Filtra por cotización padre.
     *
     * Acepta instancia Cotizacion o ID. Si es null o vacío, no altera la consulta.
     *
     * @param Builder $query Consulta base.
     * @param Cotizacion|int|string|null $cotizacion Cotización o su ID.
     * @return Builder
     */
    public function scopeCotizacionId(Builder $query, Cotizacion|int|string|null $cotizacion = null): Builder
    {
        $cotizacionId = $cotizacion instanceof Cotizacion ? $cotizacion->id : $cotizacion;

        if ($cotizacionId === null || $cotizacionId === '') {
            return $query;
        }

        return $query->where('cotizacion_id', $cotizacionId);
    }

    /**
     * Filtra por producto de catálogo.
     *
     * Acepta instancia Producto o ID. Si es null o vacío, no altera la consulta.
     *
     * @param Builder $query Consulta base.
     * @param Producto|int|string|null $producto Producto o su ID.
     * @return Builder
     */
    public function scopeProductoId(Builder $query, Producto|int|string|null $producto = null): Builder
    {
        $productoId = $producto instanceof Producto ? $producto->id : $producto;

        if ($productoId === null || $productoId === '') {
            return $query;
        }

        return $query->where('producto_id', $productoId);
    }

    /**
     * Relación con la cotización padre.
     *
     * @return BelongsTo
     */
    public function cotizacion(): BelongsTo
    {
        return $this->belongsTo(Cotizacion::class, 'cotizacion_id');
    }

    /**
     * Relación con el producto del catálogo.
     *
     * @return BelongsTo
     */
    public function productos(): BelongsTo
    {
        return $this->belongsTo(Producto::class, 'producto_id', 'id');
    }
}
