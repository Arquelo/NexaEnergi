<?php

namespace App\Models\Cotizaciones;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modelo Eloquent de configuración PDF empresarial de una tarifa.
 *
 * Persiste banderas y textos usados al generar el PDF empresarial.
 */
class TarifaEmpresarialConfiguracion extends Model
{
    use HasFactory;

    protected $table = 'cot_tarifa_empresarial_configuraciones';
    protected $guarded = [];

    protected $casts = [
        'limite_demanda_kw' => 'float',
        'mostrar_mensaje_promocional' => 'boolean',
        'mostrar_demanda_poca_tension' => 'boolean',
        'mostrar_demanda_media_tension' => 'boolean',
        'mostrar_demanda_alta_tension' => 'boolean',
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
