<?php

namespace App\Models\Cotizaciones;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Modelo Eloquent de categorías de producto.
 *
 * Persiste la categoría, relaciones y scopes de filtrado (tipo producto, nombre).
 * El CRUD de catálogo vive en App\Services\Cotizaciones\CategoriaService.
 */
class Categoria extends Model
{
    use HasFactory;

    protected $table = 'cot_categorias';
    protected $guarded = [];

    /**
     * Relación con el tipo de producto de la categoría.
     *
     * @return BelongsTo
     */
    public function tipoProducto(): BelongsTo
    {
        return $this->belongsTo(TipoProducto::class, 'tipo_producto_id');
    }

    /**
     * Relación con los productos que pertenecen a la categoría.
     *
     * @return HasMany
     */
    public function productos(): HasMany
    {
        return $this->hasMany(Producto::class, 'categoria_id');
    }

    /**
     * Filtra por tipo de producto.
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

        return $query->where('tipo_producto_id', $tipoProductoId);
    }

    /**
     * Filtra por nombre de categoría parcial (LIKE).
     *
     * Si $categoria es null o cadena vacía, no altera la consulta.
     *
     * @param Builder $query Consulta base.
     * @param string|null $categoria Texto a buscar en categoria.
     * @return Builder
     */
    public function scopeCategoria(Builder $query, ?string $categoria = null): Builder
    {
        if ($categoria === null || $categoria === '') {
            return $query;
        }

        return $query->where('categoria', 'like', '%' . $categoria . '%');
    }
}
