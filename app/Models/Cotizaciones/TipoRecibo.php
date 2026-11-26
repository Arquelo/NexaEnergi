<?php

namespace App\Models\Cotizaciones;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Modelo Eloquent de tipos de recibo CFE.
 *
 * Catálogo de periodicidad (mensual/bimestral) usado en cotizaciones.
 */
class TipoRecibo extends Model
{
    use HasFactory;

    protected $table = 'cot_tipo_recibos';
    protected $guarded = [];

    /**
     * Relación con las cotizaciones que usan este tipo de recibo.
     *
     * @return HasMany
     */
    public function cotizaciones(): HasMany
    {
        return $this->hasMany(Cotizacion::class, 'recibo_id');
    }
}
