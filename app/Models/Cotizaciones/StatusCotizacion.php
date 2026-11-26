<?php

namespace App\Models\Cotizaciones;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Modelo Eloquent de estatus de cotización.
 *
 * Catálogo de estados (ej. en proceso, finalizada) usados por cotizaciones.
 */
class StatusCotizacion extends Model
{
    use HasFactory;

    protected $table = 'cot_status_cotizaciones';
    protected $guarded = [];

    /**
     * Relación con las cotizaciones que tienen este estatus.
     *
     * @return HasMany
     */
    public function cotizaciones(): HasMany
    {
        return $this->hasMany(Cotizacion::class, 'status_id');
    }
}
