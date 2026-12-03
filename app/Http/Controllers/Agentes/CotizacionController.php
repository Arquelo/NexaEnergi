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

        return $this->agentSuccess(
            CotizacionResource::collection($cotizaciones),
            'OK',
            200,
            $filtros
        );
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

        return $this->agentSuccess(
            new CotizacionResource($cotizacion),
            'OK',
            200,
            ['cotizacion_id' => $cotizacion->id]
        );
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

            return $this->agentSuccess(
                new CotizacionResource($cotizacion),
                'Cotización creada correctamente',
                201,
                $payload
            );
        } catch (\Throwable $e) {
            if ($response = $this->agentExceptionResponse($e, $payload)) {
                return $response;
            }

            return $this->agentError('No se pudo crear la cotización', $e->getMessage(), 400, $payload);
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
                    return $this->agentError('Error de validación', $validator->errors(), 422, $payload);
                }
            }

            $cotizacion->update($datos);
            $cotizacion->load([
                'cliente',
                'tarifa.tipoTarifa',
                'productos.productos',
                'servicios',
            ]);

            return $this->agentSuccess(
                new CotizacionResource($cotizacion),
                'Cotización actualizada correctamente',
                200,
                ['cotizacion_id' => $cotizacion->id, ...$payload]
            );
        } catch (\Throwable $e) {
            if ($response = $this->agentExceptionResponse($e, $payload)) {
                return $response;
            }

            return $this->agentError('No se pudo actualizar la cotización', $e->getMessage(), 400, $payload);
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

            return $this->show($cotizacion->fresh());
        } catch (\Throwable $e) {
            if ($response = $this->agentExceptionResponse($e, [
                'cotizacion_id' => $cotizacion->id,
                ...$payload,
            ])) {
                return $response;
            }

            return $this->agentError(
                'No se pudo registrar el panel',
                $e->getMessage(),
                400,
                ['cotizacion_id' => $cotizacion->id, ...$payload]
            );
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

            return $this->show($cotizacion->fresh());
        } catch (\Throwable $e) {
            if ($response = $this->agentExceptionResponse($e, [
                'cotizacion_id' => $cotizacion->id,
                ...$payload,
            ])) {
                return $response;
            }

            return $this->agentError(
                'No se pudo registrar el inversor',
                $e->getMessage(),
                400,
                ['cotizacion_id' => $cotizacion->id, ...$payload]
            );
        }
    }

    /**
     * Marca la cotización como finalizada (status_id = 2).
     */
    public function finalizar(Cotizacion $cotizacion): JsonResponse
    {
        $requestDto = ['cotizacion_id' => $cotizacion->id];

        try {
            $this->cotizacionService->finalizar($cotizacion);

            return $this->show($cotizacion->fresh());
        } catch (\Throwable $e) {
            return $this->agentError(
                'No se pudo finalizar la cotización',
                $e->getMessage(),
                400,
                $requestDto
            );
        }
    }

    /**
     * Genera y guarda el PDF de la cotización.
     */
    public function generarPdf(Cotizacion $cotizacion): JsonResponse
    {
        $requestDto = ['cotizacion_id' => $cotizacion->id];

        try {
            $urlFirmada = $this->pdfService->generarYGuardar($cotizacion);
            $cotizacion->refresh();

            $data = [
                'cotizacion_id' => $cotizacion->id,
                'pdf_path' => $cotizacion->pdf_path,
                'url_pdf' => $urlFirmada,
            ];

            return $this->agentSuccess($data, 'PDF generado correctamente', 200, $requestDto);
        } catch (\Throwable $e) {
            return $this->agentError('No se pudo generar el PDF', $e->getMessage(), 400, $requestDto);
        }
    }

    /**
     * Envía por correo el PDF de la cotización.
     * Genera (o regenera) el PDF si no hay ruta en BD o el archivo ya no existe en disco.
     */
    public function enviarCorreo(Cotizacion $cotizacion): JsonResponse
    {
        $requestDto = ['cotizacion_id' => $cotizacion->id];

        try {
            $this->pdfService->asegurarPdfEnDisco($cotizacion);
            $cotizacion->refresh();

            $this->mailService->enviar($cotizacion);

            $data = [
                'cotizacion_id' => $cotizacion->id,
                'correo' => $cotizacion->correo,
                'pdf_path' => $cotizacion->pdf_path,
            ];

            return $this->agentSuccess($data, 'Correo enviado correctamente', 200, $requestDto);
        } catch (\Throwable $e) {
            return $this->agentError('No se pudo enviar el correo', $e->getMessage(), 400, $requestDto);
        }
    }
}
