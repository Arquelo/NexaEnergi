<?php

namespace App\Models\Cotizaciones;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Modelo Eloquent de tipos de producto.
 *
 * Catálogo (panel, inversor, servicio, etc.) al que pertenecen las categorías.
 */
class TipoProducto extends Model
{
    use HasFactory;

    protected $table = 'cot_tipo_productos';
    protected $guarded = [];

    /**
     * Relación con las categorías de este tipo de producto.
     *
     * @return HasMany
     */
    public function categorias(): HasMany
    {
        return $this->hasMany(Categoria::class, 'tipo_producto_id');
    }
}
