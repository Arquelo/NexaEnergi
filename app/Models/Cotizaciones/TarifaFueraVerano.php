<?php

namespace App\Models\Cotizaciones;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modelo Eloquent de límites de tarifa fuera de verano.
 *
 * Persiste consumo/límite y scope por tarifa padre.
 * El CRUD vive en TarifaFueraVeranoService.
 */
class TarifaFueraVerano extends Model
{
    use HasFactory;

    protected $table = 'cot_tarifa_fuera_verano';
    protected $guarded = [];

    /**
     * Relación con la tarifa padre.
     *
     * @return BelongsTo
     */
    public function tarifa(): BelongsTo
    {
        return $this->belongsTo(Tarifa::class, 'tarifa_id');
    }

    /**
     * Filtra por tarifa padre.
     *
     * Acepta instancia Tarifa o ID. Si es null o vacío, no altera la consulta.
     *
     * @param Builder $query Consulta base.
     * @param Tarifa|int|string|null $tarifa Tarifa o su ID.
     * @return Builder
     */
    public function scopeTarifaId(Builder $query, Tarifa|int|string|null $tarifa = null): Builder
    {
        $tarifaId = $tarifa instanceof Tarifa ? $tarifa->id : $tarifa;

        if ($tarifaId === null || $tarifaId === '') {
            return $query;
        }

        return $query->where('tarifa_id', $tarifaId);
    }
}
