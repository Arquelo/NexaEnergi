<?php

namespace App\Services\Azure;

use App\Models\Azure\Conversacion;
use App\Models\Azure\EjecucionHerramienta;
use App\Models\Azure\Mensaje;
use Illuminate\Support\Collection;
use RuntimeException;

/**
 * Gestiona la persistencia local de conversaciones y mensajes IA.
 *
 * Obtiene o crea hilos, sincroniza el ID Azure, registra mensajes
 * y ejecuciones de herramientas para historial y reportes.
 */
class ConversacionService
{
    /**
     * Inyecta el servicio de conversaciones Azure.
     *
     * @param AzureConversationService $azureConversationService Alta de hilos en Azure.
     */
    public function __construct(
        protected AzureConversationService $azureConversationService
    ) {}

    /**
     * Lista conversaciones activas/archivadas del usuario para el historial.
     *
     * @param int $usuarioId Propietario autenticado.
     * @param int $limite Máximo de conversaciones a devolver.
     * @return Collection<int, Conversacion>
     */
    public function listarPorUsuario(int $usuarioId, int $limite = 40): Collection
    {
        return Conversacion::query()
            ->where('usuario_id', $usuarioId)
            ->where('estado', '!=', Conversacion::ESTADO_ELIMINADA)
            ->orderByDesc('ultimo_mensaje_at')
            ->orderByDesc('id')
            ->limit($limite)
            ->get();
    }

    /**
     * Obtiene una conversación del usuario con sus mensajes ordenados.
     *
     * @param int $usuarioId Propietario autenticado.
     * @param int $conversacionId Id local de la conversación.
     * @return Conversacion Conversación con relación mensajes cargada.
     *
     * @throws RuntimeException Si no existe o no pertenece al usuario.
     */
    public function obtenerConMensajes(int $usuarioId, int $conversacionId): Conversacion
    {
        $conversacion = Conversacion::query()
            ->where('id', $conversacionId)
            ->where('usuario_id', $usuarioId)
            ->where('estado', '!=', Conversacion::ESTADO_ELIMINADA)
            ->with(['mensajes' => function ($query) {
                $query->orderBy('id')->with('ejecucionesHerramientas');
            }])
            ->first();

        if (!$conversacion) {
            throw new RuntimeException(
                'La conversación no existe o no pertenece al usuario'
            );
        }

        return $conversacion;
    }

    /**
     * Obtiene una conversación existente del usuario o crea una nueva.
     *
     * Si falta azure_conversacion_id, la crea en Azure y la persiste.
     *
     * @param int $usuarioId Propietario autenticado.
     * @param int|null $conversacionId Id local opcional a reutilizar.
     * @return Conversacion Conversación lista para chatear.
     *
     * @throws RuntimeException Si la conversación no pertenece al usuario o falla Azure.
     */
    public function obtenerOCrear(int $usuarioId, ?int $conversacionId = null): Conversacion
    {
        if ($conversacionId !== null) {
            $conversacion = Conversacion::query()
                ->where('id', $conversacionId)
                ->where('usuario_id', $usuarioId)
                ->where('estado', '!=', Conversacion::ESTADO_ELIMINADA)
                ->first();

            if (!$conversacion) {
                throw new RuntimeException(
                    'La conversación no existe o no pertenece al usuario'
                );
            }
        } else {
            $conversacion = Conversacion::create([
                'usuario_id' => $usuarioId,
                'titulo' => 'Nueva conversación',
                'estado' => Conversacion::ESTADO_ACTIVA,
            ]);
        }

        if (!$conversacion->azure_conversacion_id) {
            $azure = $this->azureConversationService->create();
            $conversacion->azure_conversacion_id = $azure['id'];
            $conversacion->save();
        }

        return $conversacion->fresh();
    }

    /**
     * Registra el mensaje del usuario antes de llamar al agente.
     *
     * @param Conversacion $conversacion Conversación activa.
     * @param string $contenido Texto enviado por el usuario.
     * @return Mensaje Mensaje persistido en estado procesando.
     */
    public function registrarMensajeUsuario(Conversacion $conversacion, string $contenido): Mensaje
    {
        $mensaje = Mensaje::create([
            'conversacion_id' => $conversacion->id,
            'rol' => Mensaje::ROL_USER,
            'contenido' => $contenido,
            'estado' => Mensaje::ESTADO_PROCESANDO,
        ]);

        $this->actualizarActividad($conversacion);

        return $mensaje;
    }

    /**
     * Registra la respuesta del asistente y cierra el mensaje de usuario.
     *
     * @param Conversacion $conversacion Conversación activa.
     * @param Mensaje $mensajeUsuario Mensaje del usuario asociado.
     * @param array<string, mixed> $respuesta Respuesta normalizada de Azure.
     * @param int|null $duracionMs Duración de la llamada en ms.
     * @return Mensaje Mensaje del asistente persistido.
     */
    public function registrarMensajeAsistente(
        Conversacion $conversacion,
        Mensaje $mensajeUsuario,
        array $respuesta,
        ?int $duracionMs = null
    ): Mensaje {
        $mensajeUsuario->update([
            'estado' => Mensaje::ESTADO_COMPLETADO,
        ]);

        $mensaje = Mensaje::create([
            'conversacion_id' => $conversacion->id,
            'azure_respuesta_id' => $respuesta['response_id'] ?? null,
            'rol' => Mensaje::ROL_ASSISTANT,
            'contenido' => $respuesta['message'] ?? '',
            'estado' => Mensaje::ESTADO_COMPLETADO,
            'modelo' => $respuesta['model'] ?? null,
            'tokens_entrada' => data_get($respuesta, 'usage.input_tokens'),
            'tokens_salida' => data_get($respuesta, 'usage.output_tokens'),
            'tokens_totales' => data_get($respuesta, 'usage.total_tokens'),
            'duracion_ms' => $duracionMs,
            'metadatos' => [
                'status' => $respuesta['status'] ?? null,
            ],
        ]);

        $this->registrarHerramientas(
            $mensaje,
            $respuesta['herramientas'] ?? []
        );

        $this->actualizarActividad($conversacion);

        if (!$conversacion->titulo || $conversacion->titulo === 'Nueva conversación') {
            $preview = mb_substr(trim($mensajeUsuario->contenido ?? ''), 0, 80);
            if ($preview !== '') {
                $conversacion->titulo = $preview;
                $conversacion->save();
            }
        }

        return $mensaje->load('ejecucionesHerramientas');
    }

    /**
     * Persiste las ejecuciones de herramientas asociadas a un mensaje.
     *
     * @param Mensaje $mensaje Mensaje del asistente.
     * @param list<array<string, mixed>> $herramientas Tools normalizadas.
     * @return void
     */
    public function registrarHerramientas(Mensaje $mensaje, array $herramientas): void
    {
        foreach ($herramientas as $tool) {
            if (!is_array($tool)) {
                continue;
            }

            $nombre = $tool['nombre_herramienta'] ?? null;

            if (!$nombre) {
                continue;
            }

            $estado = $tool['estado'] ?? 'desconocido';
            $completado = in_array($estado, ['completado', 'fallido', 'incompleto', 'cancelado'], true);

            EjecucionHerramienta::create([
                'mensaje_id' => $mensaje->id,
                'llamada_herramienta_id' => $tool['llamada_herramienta_id'] ?? null,
                'nombre_herramienta' => $nombre,
                'estado' => $estado,
                'argumentos' => $tool['argumentos'] ?? null,
                'resultado' => $tool['resultado'] ?? null,
                'duracion_ms' => $tool['duracion_ms'] ?? null,
                'iniciado_at' => now(),
                'completado_at' => $completado ? now() : null,
            ]);
        }
    }

    /**
     * Marca el mensaje de usuario como fallido tras un error.
     *
     * @param Mensaje $mensajeUsuario Mensaje a marcar.
     * @param string $detalle Detalle del error.
     * @return void
     */
    public function marcarFallido(Mensaje $mensajeUsuario, string $detalle): void
    {
        $mensajeUsuario->update([
            'estado' => Mensaje::ESTADO_FALLIDO,
            'metadatos' => array_merge($mensajeUsuario->metadatos ?? [], [
                'error' => $detalle,
            ]),
        ]);
    }

    /**
     * Actualiza la marca de última actividad de la conversación.
     *
     * @param Conversacion $conversacion Conversación a actualizar.
     * @return void
     */
    public function actualizarActividad(Conversacion $conversacion): void
    {
        $conversacion->ultimo_mensaje_at = now();
        $conversacion->save();
    }
}
