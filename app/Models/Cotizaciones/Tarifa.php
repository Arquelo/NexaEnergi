<?php

namespace App\Models\Cotizaciones;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Modelo Eloquent de tarifas eléctricas.
 *
 * Persiste la tarifa, relaciones (detalles, verano, DAC, config PDF)
 * y scopes de filtrado. La configuración base vive en TarifaService.
 */
class Tarifa extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'cot_tarifas';
    protected $guarded = [];

    protected $casts = [
        'costo' => 'float',
        'pago_anual' => 'float',
        'pago_bimestral' => 'float',
        'aplica_informacion_dac' => 'boolean',
    ];

    /**
     * Relación con el tipo de tarifa (residencial/empresarial).
     *
     * @return BelongsTo
     */
    public function tipoTarifa(): BelongsTo
    {
        return $this->belongsTo(TipoTarifa::class, 'tipo_tarifa_id');
    }

    /**
     * Relación con los detalles mensuales de consumo.
     *
     * @return HasMany
     */
    public function tarifaDetalle(): HasMany
    {
        return $this->hasMany(TarifaDetalle::class, 'tarifa_id');
    }

    /**
     * Relación con los registros fuera de verano.
     *
     * @return HasMany
     */
    public function tarifaFueraVerano(): HasMany
    {
        return $this->hasMany(TarifaFueraVerano::class, 'tarifa_id');
    }

    /**
     * Relación con los registros de verano.
     *
     * @return HasMany
     */
    public function tarifaVerano(): HasMany
    {
        return $this->hasMany(TarifaVerano::class, 'tarifa_id');
    }

    /**
     * Relación con la información DAC por región.
     *
     * @return HasMany
     */
    public function tarifaInformacionDac(): HasMany
    {
        return $this->hasMany(TarifaInformacionDac::class, 'tarifa_id');
    }

    /**
     * Relación con la configuración PDF empresarial.
     *
     * El nombre conserva el typo histórico usado en el proyecto.
     *
     * @return HasOne
     */
    public function tarifaEmpresarialConfigurcion(): HasOne
    {
        return $this->hasOne(TarifaEmpresarialConfiguracion::class, 'tarifa_id');
    }

    /**
     * Relación con la configuración PDF residencial.
     *
     * @return HasOne
     */
    public function tarifaResidencialConfiguracion(): HasOne
    {
        return $this->hasOne(TarifaResidencialConfiguracion::class, 'tarifa_id');
    }

    /**
     * Filtra por nombre de tarifa parcial (LIKE).
     *
     * Si $tarifa es null o cadena vacía, no altera la consulta.
     *
     * @param Builder $query Consulta base.
     * @param string|null $tarifa Texto a buscar en tarifa.
     * @return Builder
     */
    public function scopeTarifa(Builder $query, ?string $tarifa = null): Builder
    {
        if ($tarifa === null || $tarifa === '') {
            return $query;
        }

        return $query->where('tarifa', 'like', '%' . $tarifa . '%');
    }

    /**
     * Filtra por tipo de tarifa.
     *
     * Si $tipoTarifaId es null o cadena vacía, no altera la consulta.
     *
     * @param Builder $query Consulta base.
     * @param mixed $tipoTarifaId ID de tipo de tarifa.
     * @return Builder
     */
    public function scopeTipoTarifaId(Builder $query, $tipoTarifaId = null): Builder
    {
        if ($tipoTarifaId === null || $tipoTarifaId === '') {
            return $query;
        }

        return $query->where('tipo_tarifa_id', $tipoTarifaId);
    }

    /**
     * Excluye una tarifa por ID.
     *
     * Acepta instancia Tarifa o ID. Si es null o vacío, no altera la consulta.
     *
     * @param Builder $query Consulta base.
     * @param Tarifa|int|string|null $tarifa Tarifa a excluir o su ID.
     * @return Builder
     */
    public function scopeExceptoId(Builder $query, Tarifa|int|string|null $tarifa = null): Builder
    {
        $tarifaId = $tarifa instanceof Tarifa ? $tarifa->id : $tarifa;

        if ($tarifaId === null || $tarifaId === '') {
            return $query;
        }

        return $query->where('id', '!=', $tarifaId);
    }

    /**
     * Solo tarifas con kwh_anual residencial configurado y mayor a cero.
     *
     * @param Builder $query Consulta base.
     * @return Builder
     */
    public function scopeConKwhAnualResidencial(Builder $query): Builder
    {
        return $query->whereHas('tarifaResidencialConfiguracion', function (Builder $config) {
            $config->whereNotNull('kwh_anual')
                ->where('kwh_anual', '>', 0);
        });
    }
}
