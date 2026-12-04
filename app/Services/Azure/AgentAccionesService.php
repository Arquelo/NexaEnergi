<?php

namespace App\Services\Azure;

/**
 * Lee el OpenAPI de tools y lo presenta como capacidades y límites del agente.
 */
class AgentAccionesService
{
    /**
     * @return array<string, mixed>
     */
    public function catalogo(): array
    {
        $path = $this->resolverRuta();
        if ($path === null) {
            return $this->vacio('No se encontró instruction.json.');
        }

        $contenido = file_get_contents($path);
        $spec = is_string($contenido) ? json_decode($contenido, true) : null;
        if (!is_array($spec)) {
            return $this->vacio('El archivo de instrucciones no es un JSON válido.');
        }

        return $this->desdeSpec($spec);
    }

    /**
     * @param array<string, mixed> $spec
     * @return array<string, mixed>
     */
    public function desdeSpec(array $spec): array
    {
        $ordenTags = [];
        foreach ($spec['tags'] ?? [] as $tag) {
            if (is_array($tag) && !empty($tag['name'])) {
                $ordenTags[] = (string) $tag['name'];
            }
        }

        $grupos = [];
        foreach ($spec['paths'] ?? [] as $ruta => $operaciones) {
            if (!is_array($operaciones)) {
                continue;
            }

            foreach ($operaciones as $metodo => $operacion) {
                if (!is_array($operacion) || empty($operacion['operationId'])) {
                    continue;
                }

                $tag = (string) (($operacion['tags'][0] ?? null) ?: 'General');
                $verbo = strtoupper((string) $metodo);
                $resumen = trim((string) ($operacion['summary'] ?? $operacion['operationId']));

                $grupos[$tag]['acciones'][] = [
                    'id' => (string) $operacion['operationId'],
                    'metodo' => $verbo,
                    'tipo' => $this->tipo($verbo),
                    'resumen' => $resumen,
                    'ruta' => (string) $ruta,
                    'confirmacion' => str_contains(mb_strtolower($resumen), 'confirm'),
                ];
                $grupos[$tag]['verbos'][$verbo] = true;
            }
        }

        $lista = [];
        $nombres = array_values(array_unique(array_merge($ordenTags, array_keys($grupos))));
        foreach ($nombres as $nombre) {
            if (!isset($grupos[$nombre])) {
                continue;
            }

            $verbos = array_keys($grupos[$nombre]['verbos']);
            $lista[] = [
                'nombre' => $nombre,
                'acciones' => $grupos[$nombre]['acciones'],
                'limite' => $this->limiteDelGrupo($nombre, $verbos),
            ];
        }

        return [
            'disponible' => true,
            'version' => (string) data_get($spec, 'info.version', ''),
            'titulo' => (string) data_get($spec, 'info.title', 'Herramientas del agente'),
            'grupos' => $lista,
            'reglas' => $this->reglas(),
            'fuera' => $this->fueraDeAlcance(),
            'total' => array_sum(array_map(static fn (array $grupo) => count($grupo['acciones']), $lista)),
        ];
    }

    /**
     * @param list<string> $verbos
     */
    private function limiteDelGrupo(string $tag, array $verbos): ?string
    {
        $escribe = array_intersect($verbos, ['POST', 'PUT', 'PATCH', 'DELETE']) !== [];
        if (!$escribe) {
            return 'Solo consulta. No crea, actualiza ni elimina.';
        }

        $partes = [];
        if (!in_array('POST', $verbos, true) && in_array($tag, ['Tarifas', 'Servicios'], true)) {
            $partes[] = 'No da de alta registros.';
        }
        if (!in_array('DELETE', $verbos, true) && in_array($tag, ['Tarifas', 'Servicios', 'Cotizaciones'], true)) {
            $partes[] = 'No elimina registros de este dominio.';
        }

        return $partes === [] ? null : implode(' ', $partes);
    }

    private function tipo(string $verbo): string
    {
        return match ($verbo) {
            'GET' => 'Consulta',
            'POST' => 'Alta o acción',
            'PUT', 'PATCH' => 'Actualización',
            'DELETE' => 'Eliminación',
            default => $verbo,
        };
    }

    /**
     * @return list<string>
     */
    private function reglas(): array
    {
        return [
            'No inventa identificadores. Si no tiene el id, busca con los filtros del contrato.',
            'No lista un catálogo completo para filtrarlo él mismo. El máximo es 100 registros y el filtro ocurre en el servidor.',
            'Si un id no existe, no vuelve a intentar ese mismo id.',
            'Si hay varias coincidencias, pide un dato más específico o el id. No elige un registro al azar.',
            'Antes de eliminar un cliente o un producto, pide confirmación.',
            'Para cerrar una cotización y enviarla, usa el workflow de cierre. No encadena finalizar, PDF y correo salvo que haya que recuperar un paso.',
            'Si una herramienta responde que no pudo completar la operación, explica ese motivo. No inventa un resultado.',
        ];
    }

    /**
     * @return list<string>
     */
    private function fueraDeAlcance(): array
    {
        return [
            'Usuarios y permisos del sistema',
            'Categorías de productos',
            'Productos iniciales del catálogo',
            'Factores de producción solar',
            'Subtarifas de verano, fuera de verano y DAC',
            'Cambiar el diseño o la navegación de la aplicación',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function vacio(string $motivo): array
    {
        return [
            'disponible' => false,
            'motivo' => $motivo,
            'version' => null,
            'titulo' => 'Herramientas del agente',
            'grupos' => [],
            'reglas' => $this->reglas(),
            'fuera' => $this->fueraDeAlcance(),
            'total' => 0,
        ];
    }

    private function resolverRuta(): ?string
    {
        $candidatas = array_filter([
            config('agent.instruction_path'),
            base_path('../AgentesNode/instruction.json'),
        ]);

        foreach ($candidatas as $ruta) {
            if (is_string($ruta) && is_file($ruta)) {
                return $ruta;
            }
        }

        return null;
    }
}
