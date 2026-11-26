<?php

namespace App\Models\Cotizaciones;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modelo Eloquent de productos iniciales de cotización.
 *
 * Marca productos del catálogo que se agregan automáticamente al crear
 * una cotización. El CRUD vive en ProductoInicialService.
 */
class ProductoInicial extends Model
{
    use HasFactory;

    protected $table = 'cot_productos_iniciales';
    protected $guarded = [];

    protected $casts = [
        'sincroniza_con_paneles' => 'boolean',
    ];

    /**
     * Relación con el producto del catálogo.
     *
     * @return BelongsTo
     */
    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class, 'producto_id');
    }
}
