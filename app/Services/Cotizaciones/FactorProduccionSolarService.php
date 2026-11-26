<?php

namespace App\Services\Cotizaciones;

use App\Models\Cotizaciones\FactorProduccionSolar;
use Illuminate\Support\Collection;
use InvalidArgumentException;
use RuntimeException;

/**
 * Gestiona los factores de producción solar del sistema.
 *
 * Incluye listado/actualización de catálogo y consultas de valores
 * usados en los cálculos de cotización (horas sol, eficiencia, etc.).
 */
class FactorProduccionSolarService
{
    /**
     * Lista todos los factores (id, factor, valor).
     *
     * @return Collection<int, FactorProduccionSolar>
     */
    public function listar(): Collection
    {
        return FactorProduccionSolar::all(['id', 'factor', 'valor']);
    }

    /**
     * Actualiza el valor de un factor.
     *
     * @param FactorProduccionSolar $factor Factor a actualizar.
     * @param array<string, mixed> $datos Campos validados (valor).
     * @return void
     *
     * @throws RuntimeException Si falla la actualización.
     */
    public function actualizar(FactorProduccionSolar $factor, array $datos): void
    {
        if (!$factor->update(['valor' => $datos['valor']])) {
            throw new RuntimeException('Ocurrió un error al actualizar el factor.');
        }
    }

    /**
     * Obtiene el valor numérico de un factor por su nombre.
     *
     * @param string $factor Nombre del factor (ej. HORAS SOL).
     * @return float|null Valor del factor, o null si no existe.
     */
    public function obtenerValorPorFactor(string $factor): ?float
    {
        $valor = FactorProduccionSolar::factor($factor)->value('valor');

        return is_null($valor) ? null : (float) $valor;
    }

    /**
     * Obtiene el valor del factor HORAS SOL.
     *
     * @return float|null Horas sol diarias configuradas.
     */
    public function obtenerHorasSol(): ?float
    {
        return $this->obtenerValorPorFactor(FactorProduccionSolar::FACTOR_HORAS_SOL);
    }

    /**
     * Obtiene el valor del factor EFICIENCIA.
     *
     * @return float|null Eficiencia del sistema (0-1).
     */
    public function obtenerEficiencia(): ?float
    {
        return $this->obtenerValorPorFactor(FactorProduccionSolar::FACTOR_EFICIENCIA);
    }

    /**
     * Obtiene el valor del factor SOBREDIMENSIONAMIENTO.
     *
     * @return float|null Factor de sobredimensionamiento de inversores.
     */
    public function obtenerSobredimensionamiento(): ?float
    {
        return $this->obtenerValorPorFactor(FactorProduccionSolar::FACTOR_SOBREDIM);
    }

    /**
     * Obtiene las horas sol de un mes (1 = enero … 12 = diciembre).
     *
     * Según el seeder, los meses corresponden a ids 4–15.
     *
     * @param int $mes Número de mes entre 1 y 12.
     * @return float|null Valor de horas sol del mes.
     *
     * @throws InvalidArgumentException Si el mes está fuera de rango.
     */
    public function obtenerHorasSolMes(int $mes): ?float
    {
        if ($mes < 1 || $mes > 12) {
            throw new InvalidArgumentException('El mes debe estar entre 1 y 12.');
        }

        $id = 3 + $mes;
        $valor = FactorProduccionSolar::id($id)->value('valor');

        return is_null($valor) ? null : (float) $valor;
    }

    /**
     * Devuelve las horas sol de los 12 meses del año.
     *
     * @return array<int, float|null> Valores mensuales indexados 0–11.
     */
    public function obtenerHorasSolMensuales(): array
    {
        $valores = [];

        for ($mes = 1; $mes <= 12; $mes++) {
            $valores[] = $this->obtenerHorasSolMes($mes);
        }

        return $valores;
    }
}
