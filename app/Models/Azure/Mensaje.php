<?php

namespace App\Models\Azure;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Representa un mensaje dentro de una conversación IA.
 *
 * Persistencia y relaciones; la orquestación está en ConversacionService.
 */
class Mensaje extends Model
{
    public const ROL_USER = 'user';
    public const ROL_ASSISTANT = 'assistant';

    public const ESTADO_PENDIENTE = 'pendiente';
    public const ESTADO_PROCESANDO = 'procesando';
    public const ESTADO_COMPLETADO = 'completado';
    public const ESTADO_FALLIDO = 'fallido';
    public const ESTADO_INCOMPLETO = 'incompleto';
    public const ESTADO_CANCELADO = 'cancelado';

    /**
     * Nombre de la tabla.
     *
     * @var string
     */
    protected $table = 'ia_mensajes';

    /**
     * Atributos asignables masivamente.
     *
     * @var list<string>
     */
    protected $fillable = [
        'conversacion_id',
        'azure_respuesta_id',
        'rol',
        'contenido',
        'estado',
        'modelo',
        'tokens_entrada',
        'tokens_salida',
        'tokens_totales',
        'duracion_ms',
        'metadatos',
    ];

    /**
     * Casts de atributos.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'metadatos' => 'array',
        'tokens_entrada' => 'integer',
        'tokens_salida' => 'integer',
        'tokens_totales' => 'integer',
        'duracion_ms' => 'integer',
    ];

    /**
     * Conversación a la que pertenece el mensaje.
     *
     * @return BelongsTo
     */
    public function conversacion(): BelongsTo
    {
        return $this->belongsTo(Conversacion::class, 'conversacion_id');
    }

    /**
     * Ejecuciones de herramientas asociadas al mensaje.
     *
     * @return HasMany
     */
    public function ejecucionesHerramientas(): HasMany
    {
        return $this->hasMany(EjecucionHerramienta::class, 'mensaje_id');
    }
}
