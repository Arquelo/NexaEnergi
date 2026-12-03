<?php

namespace App\Http\Controllers\Agentes;

use App\Http\Controllers\Controller;
use App\Models\Cotizaciones\Cotizacion;
use App\Services\Cotizaciones\CotizacionMailService;
use App\Services\Cotizaciones\CotizacionPdfService;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * TEMPORAL: formulario web para probar envío de correo de cotización.
 *
 * GET  /temp/enviar-correo-cotizacion
 * POST /temp/enviar-correo-cotizacion
 */
class TempCotizacionMailController extends Controller
{
    public function __construct(
        protected CotizacionPdfService $pdfService,
        protected CotizacionMailService $mailService
    ) {}

    public function form(): View
    {
        return view('azure.temp_enviar_correo_cotizacion');
    }

    public function enviar(Request $request)
    {
        $validated = $request->validate([
            'cotizacion_id' => ['required', 'integer', 'min:1'],
        ]);

        $id = (int) $validated['cotizacion_id'];
        $cotizacion = Cotizacion::query()->find($id);

        if (!$cotizacion) {
            return back()
                ->withInput()
                ->with('temp_mail_error', "No existe la cotización #{$id}.");
        }

        try {
            $this->pdfService->asegurarPdfEnDisco($cotizacion);
            $cotizacion->refresh();
            $this->mailService->enviar($cotizacion);

            return back()->with(
                'temp_mail_ok',
                "Correo enviado. Cotización #{$cotizacion->id} → {$cotizacion->correo}. PDF: {$cotizacion->pdf_path}"
            );
        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with('temp_mail_error', $e->getMessage());
        }
    }
}
