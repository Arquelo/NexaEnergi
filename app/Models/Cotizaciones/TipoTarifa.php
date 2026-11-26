<?php

namespace App\Models\Cotizaciones;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Modelo Eloquent de tipos de tarifa.
 *
 * Catálogo (residencial, empresarial, etc.) al que pertenecen las tarifas.
 */
class TipoTarifa extends Model
{
    use HasFactory;

    protected $table = 'cot_tipo_tarifas';
    protected $guarded = [];

    /**
     * Relación con las tarifas de este tipo.
     *
     * @return HasMany
     */
    public function tarifas(): HasMany
    {
        return $this->hasMany(Tarifa::class, 'tipo_tarifa_id');
    }
}
