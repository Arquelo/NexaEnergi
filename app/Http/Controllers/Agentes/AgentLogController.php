<?php

namespace App\Http\Controllers\Agentes;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\File;

/**
 * TEMPORAL: visualiza el log del canal `agentes` para rastreo de tools.
 *
 * Ruta: GET /temp/agentes-log?date=Y-m-d&lines=500
 * Quitar cuando ya no se necesite depuración.
 */
class AgentLogController extends Controller
{
    public function show(Request $request): Response
    {
        $date = $request->query('date', now()->format('Y-m-d'));
        $lines = max(50, min(5000, (int) $request->query('lines', 500)));

        $dailyPath = storage_path("logs/agentes-{$date}.log");
        $plainPath = storage_path('logs/agentes.log');
        $path = File::exists($dailyPath) ? $dailyPath : $plainPath;

        if (!File::exists($path)) {
            $available = collect(File::glob(storage_path('logs/agentes*.log')))
                ->map(fn ($file) => basename($file))
                ->values()
                ->all();

            $body = "No hay log de agentes todavía.\n"
                . "Buscado: {$dailyPath}\n"
                . "También: {$plainPath}\n"
                . 'Archivos disponibles: ' . (empty($available) ? '(ninguno)' : implode(', ', $available))
                . "\n";

            return response($body, 404, [
                'Content-Type' => 'text/plain; charset=UTF-8',
                'X-Temp-Route' => 'agentes-log',
            ]);
        }

        $content = $this->tailFile($path, $lines);
        $header = "=== TEMP agentes log ===\n"
            . "archivo: {$path}\n"
            . "lineas: últimas {$lines}\n"
            . "fecha query: {$date}\n"
            . "========================\n\n";

        return response($header . $content, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'X-Temp-Route' => 'agentes-log',
        ]);
    }

    protected function tailFile(string $path, int $lines): string
    {
        $content = File::get($path);
        if ($content === '') {
            return "(archivo vacío)\n";
        }

        $all = preg_split("/\r\n|\n|\r/", $content) ?: [];
        $slice = array_slice($all, -$lines);

        return implode("\n", $slice) . "\n";
    }
}
