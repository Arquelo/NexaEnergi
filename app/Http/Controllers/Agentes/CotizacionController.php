<?php

namespace App\Http\Controllers\Agentes;

use App\Http\Controllers\Agentes\Concerns\ResolvesAgentLookups;
use App\Http\Controllers\Agentes\Concerns\RespondsAsAgent;
use App\Http\Controllers\Controller;
use App\Http\Requests\Agentes\RegistrarProductoCotizacionRequest;
use App\Http\Requests\Agentes\StoreCotizacionRequest;
use App\Http\Requests\Agentes\UpdateCotizacionRequest;
use App\Http\Resources\Agentes\CotizacionResource;
use App\Models\Cotizaciones\Cotizacion;
use App\Services\Cotizaciones\CotizacionMailService;
use App\Services\Cotizaciones\CotizacionPdfService;
use App\Services\Cotizaciones\CotizacionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

/**
 * API de cotizaciones para el agente externo.
 *
 * Alta, consulta, actualización, panel/inversor, PDF y envío de correo.
 */
class CotizacionController extends Controller
{
    use RespondsAsAgent;
    use ResolvesAgentLookups;

    public function __construct(
        protected CotizacionService $cotizacionService,
        protected CotizacionPdfService $pdfService,
        protected CotizacionMailService $mailService
    ) {}

    /**
     * Lista cotizaciones. Filtros: cliente_id, status_id, numero_servicio, sort, fechas, limit.
     */
    public function index(Request $request): JsonResponse
    {
        $filtros = $request->query();
        $cotizaciones = $this->cotizacionService->buscarParaAgente($filtros);

        $data = CotizacionResource::collection($cotizaciones);
        $this->logAgentIo(__METHOD__, $filtros, $data);

        return $this->agentSuccess($data);
    }

    /**
     * Detalle de cotización con productos y servicios.
     */
    public function show(Cotizacion $cotizacion): JsonResponse
    {
        $cotizacion->load([
            'cliente',
            'tarifa.tipoTarifa',
            'productos.productos',
            'servicios',
        ]);

        $data = new CotizacionResource($cotizacion);
        $this->logAgentIo(__METHOD__, ['cotizacion_id' => $cotizacion->id], $data);

        return $this->agentSuccess($data);
    }

    /**
     * Crea cotización (cliente/tarifa por id o buscar_*).
     */
    public function store(StoreCotizacionRequest $request): JsonResponse
    {
        $payload = $request->validated();

        try {
            $datos = $this->cotizacionService->resolverReferenciasParaCrear($payload);
            $cotizacion = $this->cotizacionService->crear($datos);
            session()->forget('cotizacion_id');

            $cotizacion->load([
                'cliente',
                'tarifa.tipoTarifa',
                'productos.productos',
                'servicios',
            ]);

            $data = new CotizacionResource($cotizacion);
            $this->logAgentIo(__METHOD__, $payload, $data);

            return $this->agentSuccess(
                $data,
                'Cotización creada correctamente',
                201
            );
        } catch (\Throwable $e) {
            if ($response = $this->agentExceptionResponse($e)) {
                $this->logAgentIo(__METHOD__, $payload, ['error' => $e->getMessage()]);

                return $response;
            }

            $this->logAgentIo(__METHOD__, $payload, ['error' => $e->getMessage()]);

            return $this->agentError('No se pudo crear la cotización', $e->getMessage());
        }
    }

    /**
     * Actualiza datos de cabecera de la cotización por ID o buscar_*.
     */
    public function update(UpdateCotizacionRequest $request, ?Cotizacion $cotizacion = null): JsonResponse
    {
        $payload = $request->validated();

        try {
            $cotizacion ??= $this->cotizacionService->resolverUnicoParaAgente(
                $this->extractLookupCriteria($payload, [
                    'id',
                    'buscar_numero_servicio',
                    'cliente_id',
                ])
            );

            $datos = $this->exceptLookupKeys($payload);
            unset($datos['id']);

            if (isset($datos['numero_servicio'])) {
                $validator = Validator::make(
                    ['numero_servicio' => $datos['numero_servicio']],
                    ['numero_servicio' => [Rule::unique(Cotizacion::class, 'numero_servicio')->ignore($cotizacion->id)]]
                );

                if ($validator->fails()) {
                    return $this->agentError('Error de validación', $validator->errors(), 422);
                }
            }

            $cotizacion->update($datos);
            $cotizacion->load([
                'cliente',
                'tarifa.tipoTarifa',
                'productos.productos',
                'servicios',
            ]);

            $data = new CotizacionResource($cotizacion);
            $this->logAgentIo(__METHOD__, [
                'cotizacion_id' => $cotizacion->id,
                ...$payload,
            ], $data);

            return $this->agentSuccess(
                $data,
                'Cotización actualizada correctamente'
            );
        } catch (\Throwable $e) {
            if ($response = $this->agentExceptionResponse($e)) {
                $this->logAgentIo(__METHOD__, $payload, ['error' => $e->getMessage()]);

                return $response;
            }

            $this->logAgentIo(__METHOD__, $payload, ['error' => $e->getMessage()]);

            return $this->agentError('No se pudo actualizar la cotización', $e->getMessage());
        }
    }

    /**
     * Registra el panel solar en la cotización.
     */
    public function registrarPanel(
        RegistrarProductoCotizacionRequest $request,
        Cotizacion $cotizacion
    ): JsonResponse {
        $payload = $request->validated();

        try {
            $productoId = $this->cotizacionService->resolverProductoId($payload);
            $this->cotizacionService->registrarPanel($cotizacion->id, $productoId);

            $this->logAgentIo(__METHOD__, [
                'cotizacion_id' => $cotizacion->id,
                ...$payload,
                'producto_id_resuelto' => $productoId,
            ], ['ok' => true]);

            return $this->show($cotizacion->fresh());
        } catch (\Throwable $e) {
            if ($response = $this->agentExceptionResponse($e)) {
                $this->logAgentIo(__METHOD__, $payload, ['error' => $e->getMessage()]);

                return $response;
            }

            $this->logAgentIo(__METHOD__, $payload, ['error' => $e->getMessage()]);

            return $this->agentError('No se pudo registrar el panel', $e->getMessage());
        }
    }

    /**
     * Registra el inversor y recalcula dimensionamiento.
     */
    public function registrarInversor(
        RegistrarProductoCotizacionRequest $request,
        Cotizacion $cotizacion
    ): JsonResponse {
        $payload = $request->validated();

        try {
            $productoId = $this->cotizacionService->resolverProductoId($payload);
            $cotizacion->load(['cliente', 'productos.productos.categoria', 'productos.productos.productoInicial']);

            $this->cotizacionService->registrarInversor($cotizacion, $productoId);

            $this->logAgentIo(__METHOD__, [
                'cotizacion_id' => $cotizacion->id,
                ...$payload,
                'producto_id_resuelto' => $productoId,
            ], ['ok' => true]);

            return $this->show($cotizacion->fresh());
        } catch (\Throwable $e) {
            if ($response = $this->agentExceptionResponse($e)) {
                $this->logAgentIo(__METHOD__, $payload, ['error' => $e->getMessage()]);

                return $response;
            }

            $this->logAgentIo(__METHOD__, $payload, ['error' => $e->getMessage()]);

            return $this->agentError('No se pudo registrar el inversor', $e->getMessage());
        }
    }

    /**
     * Marca la cotización como finalizada (status_id = 2).
     */
    public function finalizar(Cotizacion $cotizacion): JsonResponse
    {
        try {
            $this->cotizacionService->finalizar($cotizacion);
            $this->logAgentIo(__METHOD__, ['cotizacion_id' => $cotizacion->id], ['ok' => true]);

            return $this->show($cotizacion->fresh());
        } catch (\Throwable $e) {
            $this->logAgentIo(__METHOD__, ['cotizacion_id' => $cotizacion->id], ['error' => $e->getMessage()]);

            return $this->agentError('No se pudo finalizar la cotización', $e->getMessage());
        }
    }

    /**
     * Genera y guarda el PDF de la cotización.
     */
    public function generarPdf(Cotizacion $cotizacion): JsonResponse
    {
        try {
            $ruta = $this->pdfService->generarYGuardar($cotizacion);
            $data = [
                'cotizacion_id' => $cotizacion->id,
                'pdf_path' => $ruta,
                'url_pdf' => asset('storage/' . $ruta),
            ];
            $this->logAgentIo(__METHOD__, ['cotizacion_id' => $cotizacion->id], $data);

            return $this->agentSuccess($data, 'PDF generado correctamente');
        } catch (\Throwable $e) {
            $this->logAgentIo(__METHOD__, ['cotizacion_id' => $cotizacion->id], ['error' => $e->getMessage()]);

            return $this->agentError('No se pudo generar el PDF', $e->getMessage());
        }
    }

    /**
     * Envía por correo el PDF de la cotización.
     * Si aún no hay PDF, lo genera antes de enviar.
     */
    public function enviarCorreo(Cotizacion $cotizacion): JsonResponse
    {
        try {
            if (!$cotizacion->pdf_path) {
                $this->pdfService->generarYGuardar($cotizacion);
                $cotizacion->refresh();
            }

            $this->mailService->enviar($cotizacion);

            $data = [
                'cotizacion_id' => $cotizacion->id,
                'correo' => $cotizacion->correo,
            ];
            $this->logAgentIo(__METHOD__, ['cotizacion_id' => $cotizacion->id], $data);

            return $this->agentSuccess($data, 'Correo enviado correctamente');
        } catch (\Throwable $e) {
            $this->logAgentIo(__METHOD__, ['cotizacion_id' => $cotizacion->id], ['error' => $e->getMessage()]);

            return $this->agentError('No se pudo enviar el correo', $e->getMessage());
        }
    }
}
