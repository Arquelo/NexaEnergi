<?php

namespace App\Services\Agentes;

use Illuminate\Database\Eloquent\Builder;

/**
 * Aplica sort, rangos de fechas y limit de consultas del agente.
 */
trait AppliesAgentQuery
{
    protected function applyAgentQuery(Builder $query, AgentQueryOptions $options): Builder
    {
        if ($options->createdAtFrom) {
            $query->whereDate('created_at', '>=', $options->createdAtFrom);
        }

        if ($options->createdAtTo) {
            $query->whereDate('created_at', '<=', $options->createdAtTo);
        }

        if ($options->updatedAtFrom) {
            $query->whereDate('updated_at', '>=', $options->updatedAtFrom);
        }

        if ($options->updatedAtTo) {
            $query->whereDate('updated_at', '<=', $options->updatedAtTo);
        }

        $query->orderBy($options->sortBy, $options->sortDir);

        if ($options->sortBy !== 'id') {
            $query->orderBy('id', $options->sortDir);
        }

        return $query->limit($options->limit);
    }
}
