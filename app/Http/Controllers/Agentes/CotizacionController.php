<?php

namespace App\Http\Controllers\Agentes;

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

/**
 * API de cotizaciones para el agente externo.
 *
 * Alta, consulta, actualización, panel/inversor, PDF y envío de correo.
 */
class CotizacionController extends Controller
{
    use RespondsAsAgent;

    public function __construct(
        protected CotizacionService $cotizacionService,
        protected CotizacionPdfService $pdfService,
        protected CotizacionMailService $mailService
    ) {}

    /**
     * Lista cotizaciones. Filtros: cliente_id, status_id, numero_servicio.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Cotizacion::query()
            ->with(['cliente', 'tarifa.tipoTarifa'])
            ->latest('id');

        if ($request->filled('cliente_id')) {
            $query->where('cliente_id', $request->query('cliente_id'));
        }

        if ($request->filled('status_id')) {
            $query->where('status_id', $request->query('status_id'));
        }

        if ($request->filled('numero_servicio')) {
            $query->where('numero_servicio', 'like', '%' . $request->query('numero_servicio') . '%');
        }

        return $this->agentSuccess(CotizacionResource::collection($query->get()));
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

        return $this->agentSuccess(new CotizacionResource($cotizacion));
    }

    /**
     * Crea cotización (incluye productos iniciales y servicios por defecto).
     */
    public function store(StoreCotizacionRequest $request): JsonResponse
    {
        try {
            $cotizacion = $this->cotizacionService->crear($request->validated());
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
                201
            );
        } catch (\Throwable $e) {
            return $this->agentError('No se pudo crear la cotización', $e->getMessage());
        }
    }

    /**
     * Actualiza datos de cabecera de la cotización.
     */
    public function update(UpdateCotizacionRequest $request, Cotizacion $cotizacion): JsonResponse
    {
        try {
            $cotizacion->update($request->validated());
            $cotizacion->load([
                'cliente',
                'tarifa.tipoTarifa',
                'productos.productos',
                'servicios',
            ]);

            return $this->agentSuccess(
                new CotizacionResource($cotizacion),
                'Cotización actualizada correctamente'
            );
        } catch (\Throwable $e) {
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
        try {
            $this->cotizacionService->registrarPanel(
                $cotizacion->id,
                (int) $request->validated('producto_id')
            );

            return $this->show($cotizacion->fresh());
        } catch (\Throwable $e) {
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
        try {
            $cotizacion->load(['cliente', 'productos.productos.categoria', 'productos.productos.productoInicial']);

            $this->cotizacionService->registrarInversor(
                $cotizacion,
                (int) $request->validated('producto_id')
            );

            return $this->show($cotizacion->fresh());
        } catch (\Throwable $e) {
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

            return $this->show($cotizacion->fresh());
        } catch (\Throwable $e) {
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

            return $this->agentSuccess([
                'cotizacion_id' => $cotizacion->id,
                'pdf_path' => $ruta,
                'url_pdf' => asset('storage/' . $ruta),
            ], 'PDF generado correctamente');
        } catch (\Throwable $e) {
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

            return $this->agentSuccess([
                'cotizacion_id' => $cotizacion->id,
                'correo' => $cotizacion->correo,
            ], 'Correo enviado correctamente');
        } catch (\Throwable $e) {
            return $this->agentError('No se pudo enviar el correo', $e->getMessage());
        }
    }
}
