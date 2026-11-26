<?php

namespace App\Models\Cotizaciones;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modelo Eloquent del servicio asociado a una cotización.
 *
 * Persiste la relación cotización–servicio y scope por cotización.
 * El alta/baja de negocio vive en CotizacionServicioService.
 */
class CotizacionServicio extends Model
{
    use HasFactory;

    protected $table = 'cot_cotizacion_servicios';
    protected $guarded = [];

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
     * Relación con la cotización padre.
     *
     * @return BelongsTo
     */
    public function cotizacion(): BelongsTo
    {
        return $this->belongsTo(Cotizacion::class, 'cotizacion_id');
    }

    /**
     * Relación con el servicio del catálogo.
     *
     * @return BelongsTo
     */
    public function servicio(): BelongsTo
    {
        return $this->belongsTo(Servicio::class, 'servicio_id');
    }
}
