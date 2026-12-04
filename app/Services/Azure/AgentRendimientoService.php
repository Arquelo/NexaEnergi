<?php

namespace App\Services\Azure;

use App\Models\Azure\Conversacion;
use App\Models\Azure\EjecucionHerramienta;
use Illuminate\Support\Facades\DB;

/**
 * Arma el reporte de uso del asistente para el usuario autenticado.
 */
class AgentRendimientoService
{
    /**
     * @return array<string, mixed>
     */
    public function paraUsuario(int $usuarioId): array
    {
        $conversaciones = Conversacion::query()
            ->where('usuario_id', $usuarioId)
            ->where('estado', '!=', Conversacion::ESTADO_ELIMINADA)
            ->withSum('mensajes as tokens_entrada', 'tokens_entrada')
            ->withSum('mensajes as tokens_salida', 'tokens_salida')
            ->withSum('mensajes as tokens_totales', 'tokens_totales')
            ->withCount('mensajes')
            ->orderByDesc('ultimo_mensaje_at')
            ->orderByDesc('id')
            ->get();

        $herramientasPorConversacion = $this->herramientasPorConversacion($usuarioId);
        $ranking = [];

        $filas = $conversaciones->map(function (Conversacion $conversacion) use ($herramientasPorConversacion, &$ranking) {
            $entrada = (int) $conversacion->tokens_entrada;
            $salida = (int) $conversacion->tokens_salida;
            $herramientas = $herramientasPorConversacion[$conversacion->id] ?? [];

            foreach ($herramientas as $herramienta) {
                $clave = $herramienta['nombre'];
                $ranking[$clave] = ($ranking[$clave] ?? 0) + $herramienta['usos'];
            }

            return [
                'id' => $conversacion->id,
                'titulo' => $conversacion->titulo ?: 'Conversación sin título',
                'fecha' => optional($conversacion->ultimo_mensaje_at ?? $conversacion->created_at)?->format('d/m/Y H:i'),
                'mensajes' => (int) $conversacion->mensajes_count,
                'tokens_entrada' => $entrada,
                'tokens_salida' => $salida,
                'tokens_totales' => (int) $conversacion->tokens_totales,
                'costo' => $this->formatoUsd($this->estimarCosto($entrada, $salida)),
                'herramientas' => $herramientas,
            ];
        })->all();

        arsort($ranking);
        $maxUsos = $ranking === [] ? 1 : max($ranking);
        $herramientas = [];
        foreach ($ranking as $nombre => $usos) {
            $herramientas[] = [
                'nombre' => $nombre,
                'usos' => $usos,
                'porcentaje' => (int) round(($usos / $maxUsos) * 100),
            ];
        }

        $entradaTotal = array_sum(array_column($filas, 'tokens_entrada'));
        $salidaTotal = array_sum(array_column($filas, 'tokens_salida'));
        $costo = $this->estimarCosto($entradaTotal, $salidaTotal);

        return [
            'modelo' => (string) config('agent.pricing.modelo', 'GPT-4.1-mini'),
            'entrada_por_mil' => (float) config('agent.pricing.entrada_por_mil', 0.00040),
            'salida_por_mil' => (float) config('agent.pricing.salida_por_mil', 0.00160),
            'totales' => [
                'conversaciones' => count($filas),
                'mensajes' => array_sum(array_column($filas, 'mensajes')),
                'tokens_entrada' => $entradaTotal,
                'tokens_salida' => $salidaTotal,
                'tokens_totales' => array_sum(array_column($filas, 'tokens_totales')),
                'herramientas' => array_sum($ranking),
                'costo' => $this->formatoUsd($costo),
            ],
            'herramientas' => $herramientas,
            'conversaciones' => $filas,
        ];
    }

    public function estimarCosto(int $entrada, int $salida): float
    {
        $precioEntrada = (float) config('agent.pricing.entrada_por_mil', 0.00040);
        $precioSalida = (float) config('agent.pricing.salida_por_mil', 0.00160);

        return ($entrada / 1000) * $precioEntrada + ($salida / 1000) * $precioSalida;
    }

    public function formatoUsd(float $monto): string
    {
        return 'USD $'.number_format($monto, 6, '.', ',');
    }

    /**
     * @return array<int, list<array{nombre: string, usos: int}>>
     */
    private function herramientasPorConversacion(int $usuarioId): array
    {
        $filas = EjecucionHerramienta::query()
            ->join('ia_mensajes', 'ia_mensajes.id', '=', 'ia_ejecuciones_herramientas.mensaje_id')
            ->join('ia_conversaciones', 'ia_conversaciones.id', '=', 'ia_mensajes.conversacion_id')
            ->where('ia_conversaciones.usuario_id', $usuarioId)
            ->where('ia_conversaciones.estado', '!=', Conversacion::ESTADO_ELIMINADA)
            ->groupBy('ia_conversaciones.id', 'ia_ejecuciones_herramientas.nombre_herramienta')
            ->select([
                'ia_conversaciones.id as conversacion_id',
                'ia_ejecuciones_herramientas.nombre_herramienta',
                DB::raw('COUNT(*) as usos'),
            ])
            ->get();

        $agrupadas = [];
        foreach ($filas as $fila) {
            $agrupadas[(int) $fila->conversacion_id][] = [
                'nombre' => EjecucionHerramienta::etiqueta((string) $fila->nombre_herramienta),
                'usos' => (int) $fila->usos,
            ];
        }

        return $agrupadas;
    }
}
