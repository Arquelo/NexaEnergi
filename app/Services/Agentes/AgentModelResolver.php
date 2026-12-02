<?php

namespace App\Services\Agentes;

use App\Exceptions\Agentes\AgentMatchNotFoundException;
use App\Exceptions\Agentes\AmbiguousAgentMatchException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Resuelve exactamente un modelo a partir de una consulta filtrada.
 */
class AgentModelResolver
{
    /**
     * @throws AgentMatchNotFoundException
     * @throws AmbiguousAgentMatchException
     */
    public function resolveUniqueOrFail(Builder $query, string $entityLabel = 'registro'): Model
    {
        $matches = (clone $query)->limit(11)->get();
        $count = $matches->count();

        if ($count === 0) {
            throw new AgentMatchNotFoundException(
                "No se encontró ningún {$entityLabel} con los criterios indicados."
            );
        }

        if ($count > 1) {
            $ids = $matches->take(10)->pluck('id')->all();

            throw new AmbiguousAgentMatchException(
                $ids,
                "Se encontraron múltiples {$entityLabel}s. Sé más específico o usa el ID para evitar cambios graves."
            );
        }

        return $matches->first();
    }
}
