<?php

namespace App\Http\Controllers\Azure;

use App\Http\Controllers\Controller;
use App\Http\Requests\Azure\ChatAgentRequest;
use App\Http\Resources\Azure\AgentChatResource;
use App\Http\Resources\Azure\ConversacionResource;
use App\Http\Resources\Azure\MensajeResource;
use App\Services\Azure\AgentAccionesService;
use App\Services\Azure\AgentRendimientoService;
use App\Services\Azure\AzureAgentService;
use App\Services\Azure\ConversacionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Orquesta el HTTP del asistente IA (Azure Agent).
 *
 * Delega chat a AzureAgentService y persistencia a ConversacionService.
 */
class AgentController extends Controller
{
    /**
     * Inyecta servicios de chat y persistencia.
     *
     * @param AzureAgentService $azureAgentService Servicio de chat Azure AI.
     * @param ConversacionService $conversacionService Persistencia local del hilo.
     */
    public function __construct(
        protected AzureAgentService $azureAgentService,
        protected ConversacionService $conversacionService,
        protected AgentRendimientoService $rendimientoService,
        protected AgentAccionesService $accionesService
    ) {}

    /**
     * Muestra la interfaz gráfica del asistente IA.
     *
     * @return View Vista del chat de asistencia.
     */
    public function index(): View
    {
        return view('azure.asistencia');
    }

    /**
     * Reporte de conversaciones, herramientas, tokens y costo estimado.
     */
    public function rendimiento(): View
    {
        $reporte = $this->rendimientoService->paraUsuario((int) Auth::id());

        return view('azure.rendimiento', [
            'reporte' => $reporte,
        ]);
    }

    /**
     * Catálogo de lo que el agente puede y no puede hacer, según instruction.json.
     */
    public function acciones(): View
    {
        return view('azure.acciones', [
            'catalogo' => $this->accionesService->catalogo(),
        ]);
    }

    /**
     * Lista el historial de conversaciones del usuario autenticado.
     *
     * @return JsonResponse Colección de conversaciones.
     */
    public function conversaciones(): JsonResponse
    {
        try {
            $data = $this->conversacionService->listarPorUsuario((int) Auth::id());

            return response()->json([
                'data' => ConversacionResource::collection($data),
            ]);
        } catch (\Exception $error) {
            return response()->json([
                'message' => $this->msg_error,
                'details' => $error->getMessage(),
            ], 400);
        }
    }

    /**
     * Devuelve una conversación con sus mensajes para continuar el chat.
     *
     * @param int $conversacion Id local de la conversación.
     * @return JsonResponse Conversación + mensajes.
     */
    public function mostrarConversacion(int $conversacion): JsonResponse
    {
        try {
            $modelo = $this->conversacionService->obtenerConMensajes(
                (int) Auth::id(),
                $conversacion
            );

            return response()->json([
                'data' => [
                    'conversacion' => new ConversacionResource($modelo),
                    'mensajes' => MensajeResource::collection($modelo->mensajes),
                ],
            ]);
        } catch (\Exception $error) {
            return response()->json([
                'message' => $this->msg_error,
                'details' => $error->getMessage(),
            ], 400);
        }
    }

    /**
     * Envía un mensaje al agente Azure, persiste el hilo y responde.
     *
     * @param ChatAgentRequest $request Mensaje y conversacion_id opcionales.
     * @return JsonResponse Respuesta del agente o error de negocio.
     */
    public function chat(ChatAgentRequest $request): JsonResponse
    {
        $datos = $request->validated();
        $mensajeUsuario = null;

        try {
            $conversacion = $this->conversacionService->obtenerOCrear(
                (int) Auth::id(),
                isset($datos['conversacion_id']) ? (int) $datos['conversacion_id'] : null
            );

            $mensajeUsuario = $this->conversacionService->registrarMensajeUsuario(
                $conversacion,
                $datos['message']
            );

            $inicio = hrtime(true);

            $respuesta = $this->azureAgentService->chat(
                $datos['message'],
                $conversacion->azure_conversacion_id
            );

            $duracionMs = (int) ((hrtime(true) - $inicio) / 1_000_000);

            $this->conversacionService->registrarMensajeAsistente(
                $conversacion,
                $mensajeUsuario,
                $respuesta,
                $duracionMs
            );

            $payload = array_merge($respuesta, [
                'conversacion_id' => $conversacion->id,
            ]);

            return response()->json([
                'message' => $this->msg_success,
                'data' => new AgentChatResource($payload),
            ]);
        } catch (\Exception $error) {
            if ($mensajeUsuario) {
                $this->conversacionService->marcarFallido(
                    $mensajeUsuario,
                    $error->getMessage()
                );
            }

            return response()->json([
                'message' => $this->msg_error,
                'details' => $error->getMessage(),
            ], 400);
        }
    }
}
