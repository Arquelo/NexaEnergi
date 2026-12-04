<?php

namespace App\Models\Azure;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Representa la ejecución de una herramienta por el agente.
 *
 * Persistencia de llamadas OpenAPI/function detectadas en la respuesta Azure.
 */
class EjecucionHerramienta extends Model
{
    /**
     * Etiqueta amigable para UI (config/agent.php).
     *
     * @return string
     */
    public function getLabelAttribute(): string
    {
        return self::etiqueta((string) $this->nombre_herramienta);
    }

    /**
     * Etiqueta visible de un operationId, con o sin prefijo de Azure.
     */
    public static function etiqueta(string $nombre): string
    {
        $prefix = (string) config('agent.tool_prefix', 'NexaEnergi_Tools_');

        if (config('agent.tools.' . $nombre)) {
            return (string) config('agent.tools.' . $nombre);
        }

        if ($prefix !== '' && str_starts_with($nombre, $prefix)) {
            $short = substr($nombre, strlen($prefix));
            if (config('agent.tools.' . $short)) {
                return (string) config('agent.tools.' . $short);
            }
        }

        return $nombre !== '' ? $nombre : 'Ejecutar herramienta';
    }

    /**
     * Nombre de la tabla.
     *
     * @var string
     */
    protected $table = 'ia_ejecuciones_herramientas';

    /**
     * Atributos asignables masivamente.
     *
     * @var list<string>
     */
    protected $fillable = [
        'mensaje_id',
        'llamada_herramienta_id',
        'nombre_herramienta',
        'estado',
        'argumentos',
        'resultado',
        'duracion_ms',
        'iniciado_at',
        'completado_at',
    ];

    /**
     * Casts de atributos.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'argumentos' => 'array',
        'resultado' => 'array',
        'duracion_ms' => 'integer',
        'iniciado_at' => 'datetime',
        'completado_at' => 'datetime',
    ];

    /**
     * Mensaje al que pertenece la ejecución.
     *
     * @return BelongsTo
     */
    public function mensaje(): BelongsTo
    {
        return $this->belongsTo(Mensaje::class, 'mensaje_id');
    }
}
