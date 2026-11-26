<?php

namespace App\Models\Cotizaciones;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Modelo Eloquent de factores de producción solar.
 *
 * Persiste nombre, valor y scopes de filtrado por id/factor.
 * Las consultas de negocio viven en FactorProduccionSolarService.
 */
class FactorProduccionSolar extends Model
{
    use HasFactory;

    protected $table = 'cat_factores_produccion_solar';
    protected $guarded = [];

    public const FACTOR_HORAS_SOL = 'HORAS SOL';
    public const FACTOR_EFICIENCIA = 'EFICIENCIA';
    public const FACTOR_SOBREDIM = 'SOBRE DIMENSIONAMIENTO';

    protected $casts = [
        'valor' => 'float',
    ];

    /**
     * Filtra por ID del factor.
     *
     * Si $id es null o cadena vacía, no altera la consulta.
     *
     * @param Builder $query Consulta base.
     * @param mixed $id Identificador del factor.
     * @return Builder
     */
    public function scopeId(Builder $query, $id = null): Builder
    {
        if ($id === null || $id === '') {
            return $query;
        }

        return $query->where('id', $id);
    }

    /**
     * Filtra por nombre exacto del factor.
     *
     * Si $factor es null o cadena vacía, no altera la consulta.
     *
     * @param Builder $query Consulta base.
     * @param string|null $factor Nombre del factor (ej. HORAS SOL).
     * @return Builder
     */
    public function scopeFactor(Builder $query, ?string $factor = null): Builder
    {
        if ($factor === null || $factor === '') {
            return $query;
        }

        return $query->where('factor', $factor);
    }
}
