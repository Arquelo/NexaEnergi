<?php

namespace App\Exceptions\Agentes;

use RuntimeException;

/**
 * Más de un registro coincide con los criterios de búsqueda del agente.
 */
class AmbiguousAgentMatchException extends RuntimeException
{
    /**
     * @param array<int, int|string> $ids
     */
    public function __construct(
        public readonly array $ids,
        string $message = 'Se encontraron múltiples coincidencias. Sé más específico o usa el ID para evitar cambios graves.'
    ) {
        parent::__construct($message);
    }

    /**
     * @return array{matches: int, ids: array<int, int|string>, hint: string}
     */
    public function toErrorPayload(): array
    {
        return [
            'matches' => count($this->ids),
            'ids' => array_values($this->ids),
            'hint' => 'Usa el id o combina más filtros (buscar_*)',
        ];
    }
}
