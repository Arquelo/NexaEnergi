<?php

namespace App\Services\Cotizaciones;

use App\Mail\SistemaMail;
use App\Models\Cotizaciones\Cotizacion;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class CotizacionMailService
{
    public function enviar(Cotizacion $cotizacion): void
    {
        if (!$cotizacion->pdf_path) {
            throw new RuntimeException('Favor de primero generar el pdf para ser enviado.');
        }

        // Usar el disco public directamente (no depende de public/storage symlink).
        if (!Storage::disk('public')->exists($cotizacion->pdf_path)) {
            throw new RuntimeException(
                "El PDF no existe en storage: {$cotizacion->pdf_path}"
            );
        }

        $pdfPath = Storage::disk('public')->path($cotizacion->pdf_path);

        if (!is_file($pdfPath)) {
            throw new RuntimeException("El PDF no existe en: $pdfPath");
        }

        $cliente = $cotizacion->cliente ?? '';
        $destinatario = trim((string) ($cotizacion->correo ?? ''));

        if ($destinatario === '') {
            throw new RuntimeException('La cotización no tiene un correo destinatario.');
        }

        Mail::to($destinatario)->send(new SistemaMail($cliente, $pdfPath, $cotizacion));
    }
}
