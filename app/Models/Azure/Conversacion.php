<?php

namespace App\Models\Azure;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Representa una conversación del asistente IA.
 *
 * Persistencia local del hilo; la lógica de negocio vive en ConversacionService.
 */
class Conversacion extends Model
{
    public const ESTADO_ACTIVA = 1;
    public const ESTADO_ARCHIVADA = 2;
    public const ESTADO_ELIMINADA = 3;

    /**
     * Nombre de la tabla.
     *
     * @var string
     */
    protected $table = 'ia_conversaciones';

    /**
     * Atributos asignables masivamente.
     *
     * @var list<string>
     */
    protected $fillable = [
        'usuario_id',
        'azure_conversacion_id',
        'titulo',
        'estado',
        'ultimo_mensaje_at',
    ];

    /**
     * Casts de atributos.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'estado' => 'integer',
        'ultimo_mensaje_at' => 'datetime',
    ];

    /**
     * Usuario propietario de la conversación.
     *
     * @return BelongsTo
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    /**
     * Mensajes de la conversación.
     *
     * @return HasMany
     */
    public function mensajes(): HasMany
    {
        return $this->hasMany(Mensaje::class, 'conversacion_id');
    }
}
