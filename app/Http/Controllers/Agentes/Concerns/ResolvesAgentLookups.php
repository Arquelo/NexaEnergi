<?php

namespace App\Http\Controllers\Agentes\Concerns;

use App\Exceptions\Agentes\AgentMatchNotFoundException;

/**
 * Utilidades para separar criterios buscar_* del payload de mutación.
 */
trait ResolvesAgentLookups
{
    /**
     * @param array<string, mixed> $input
     * @param array<int, string> $keys
     * @return array<string, mixed>
     *
     * @throws AgentMatchNotFoundException
     */
    protected function extractLookupCriteria(array $input, array $keys, bool $requireAtLeastOne = true): array
    {
        $criteria = [];

        foreach ($keys as $key) {
            if (array_key_exists($key, $input) && $input[$key] !== null && $input[$key] !== '') {
                $criteria[$key] = $input[$key];
            }
        }

        if ($requireAtLeastOne && $criteria === []) {
            throw new AgentMatchNotFoundException(
                'Debes indicar al menos un criterio de búsqueda (id o buscar_*) o usar el ID en la ruta.'
            );
        }

        return $criteria;
    }

    /**
     * @param array<string, mixed> $input
     * @return array<string, mixed>
     */
    protected function exceptLookupKeys(array $input): array
    {
        return collect($input)
            ->reject(fn ($value, $key) => is_string($key) && str_starts_with($key, 'buscar_'))
            ->all();
    }
}
