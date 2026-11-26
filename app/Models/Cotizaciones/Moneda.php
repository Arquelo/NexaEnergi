<?php

namespace App\Models\Cotizaciones;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Modelo Eloquent de monedas del catálogo de productos.
 *
 * Persiste la moneda y su relación con productos.
 */
class Moneda extends Model
{
    use HasFactory;

    protected $table = 'cot_monedas';
    protected $guarded = [];

    /**
     * Relación con los productos que usan esta moneda.
     *
     * @return HasMany
     */
    public function productos(): HasMany
    {
        return $this->hasMany(Producto::class, 'moneda_id');
    }
}
