<?php

namespace App\Services\Agentes;

use Illuminate\Http\Request;

/**
 * Opciones comunes de consulta para endpoints del agente.
 *
 * Limit default/max 100, sort y rangos de fechas sobre created_at/updated_at.
 */
class AgentQueryOptions
{
    public const DEFAULT_LIMIT = 100;
    public const MAX_LIMIT = 100;
    public const DEFAULT_SORT_BY = 'id';
    public const DEFAULT_SORT_DIR = 'desc';

    /**
     * @param array<int, string> $allowedSortColumns
     */
    public function __construct(
        public readonly int $limit,
        public readonly string $sortBy,
        public readonly string $sortDir,
        public readonly ?string $createdAtFrom,
        public readonly ?string $createdAtTo,
        public readonly ?string $updatedAtFrom,
        public readonly ?string $updatedAtTo,
        public readonly array $allowedSortColumns = ['id'],
    ) {}

    /**
     * @param array<int, string> $allowedSortColumns Debe incluir al menos id.
     */
    public static function fromRequest(Request $request, array $allowedSortColumns): self
    {
        $allowed = array_values(array_unique(array_merge(['id'], $allowedSortColumns)));

        $limit = (int) $request->input('limit', self::DEFAULT_LIMIT);
        if ($limit < 1) {
            $limit = self::DEFAULT_LIMIT;
        }
        $limit = min($limit, self::MAX_LIMIT);

        $sortBy = (string) $request->input('sort_by', self::DEFAULT_SORT_BY);
        if (! in_array($sortBy, $allowed, true)) {
            $sortBy = self::DEFAULT_SORT_BY;
        }

        $sortDir = strtolower((string) $request->input('sort_dir', self::DEFAULT_SORT_DIR));
        if (! in_array($sortDir, ['asc', 'desc'], true)) {
            $sortDir = self::DEFAULT_SORT_DIR;
        }

        return new self(
            limit: $limit,
            sortBy: $sortBy,
            sortDir: $sortDir,
            createdAtFrom: self::nullableString($request->input('created_at_from')),
            createdAtTo: self::nullableString($request->input('created_at_to')),
            updatedAtFrom: self::nullableString($request->input('updated_at_from')),
            updatedAtTo: self::nullableString($request->input('updated_at_to')),
            allowedSortColumns: $allowed,
        );
    }

    /**
     * @param array<string, mixed> $filters
     * @param array<int, string> $allowedSortColumns
     */
    public static function fromArray(array $filters, array $allowedSortColumns): self
    {
        $request = Request::create('/', 'GET', $filters);

        return self::fromRequest($request, $allowedSortColumns);
    }

    private static function nullableString(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        return (string) $value;
    }
}
