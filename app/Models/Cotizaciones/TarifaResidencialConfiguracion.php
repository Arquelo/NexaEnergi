<?php

namespace App\Models\Cotizaciones;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modelo Eloquent de configuración PDF residencial de una tarifa.
 *
 * Persiste kWh, promedios, temperatura y banderas de secciones del PDF.
 */
class TarifaResidencialConfiguracion extends Model
{
    use HasFactory;

    protected $table = 'cot_tarifa_residencial_configuraciones';
    protected $guarded = [];

    protected $casts = [
        'kwh_mensuales' => 'float',
        'kwh_anual' => 'float',
        'promedio_consumo_mensual' => 'float',
        'promedio_consumo_bimestral' => 'float',
        'temperatura_promedio_verano' => 'float',
        'mostrar_descripcion_tarifa_domestica' => 'boolean',
        'mostrar_descripcion_tarifa_dac' => 'boolean',
        'subsidio_general' => 'boolean',
        'subsidio_verano' => 'boolean',
        'mostrar_detalles_generales' => 'boolean',
        'mostrar_consumo_fijo_anual' => 'boolean',
        'mostrar_consumo_temporada' => 'boolean',
        'mostrar_detalles_fuera_verano' => 'boolean',
        'mostrar_detalles_verano' => 'boolean',
        'mostrar_precios' => 'boolean',
        'mostrar_requisitos_salida_dac' => 'boolean',
    ];

    /**
     * Relación con la tarifa padre.
     *
     * @return BelongsTo
     */
    public function tarifa(): BelongsTo
    {
        return $this->belongsTo(Tarifa::class, 'tarifa_id');
    }
}
