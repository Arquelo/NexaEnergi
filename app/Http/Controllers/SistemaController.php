<?php

namespace App\Http\Controllers;

use App\Models\Cotizaciones\Cotizacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

class SistemaController extends Controller
{
    // Funcion para crear urls protegidas para ver archivos
    public static function generarUrlDocumentoPdf($nombre_archivo)
    {
        try {
            // Encriptar nombre del archivo
            $encrypted = encrypt($nombre_archivo);
            // Crear URL firmada válida por 30 minutos
            $url = URL::temporarySignedRoute('documentos.pdf', now()->addMinutes(30), ['archivo' => $encrypted]);
            // Devolver la url a la vista
            return $url;
        } catch (\Throwable $th) {
            return null;
        }
    }

    // Funcion para mostrar los documentos pdfs que esten encriptados
    public static function mostrarDocumentoPdf(Request $request)
    {
        try {
            // Desencriptar nombre
            $nombre_archivo = decrypt($request->archivo);
            // Construir nombre real
            $archivo = $nombre_archivo . ".pdf";
            $path = storage_path("app/public/pdfs/{$archivo}");
            // Validar existencia
            if (!file_exists($path)) abort(404, "El archivo no existe.");
            // Mostrar PDF
            return response()->file($path);
        } catch (\Throwable $th) {
            return view('errors.404');
        }
    }

//    public function enviarCorreoCotizacion()
//    {
//        $cliente = 123;
//        $url = 123;
//
//        Mail::to($Cotizacion->correo)->send(new CotizacionMail($cliente, $url));
//
//        return response()->json(["message" => "Correo enviado"]);
//    }
}
