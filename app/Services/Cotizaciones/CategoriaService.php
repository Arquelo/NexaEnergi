<?php

namespace App\Services\Cotizaciones;

use App\Models\Cotizaciones\Categoria;
use App\Models\Cotizaciones\TipoProducto;
use Illuminate\Support\Collection;
use RuntimeException;

/**
 * Gestiona el catálogo de categorías de producto.
 *
 * Incluye listado con filtros, tipos de producto y CRUD básico.
 */
class CategoriaService
{
    /**
     * Lista categorías con filtros opcionales.
     *
     * @param mixed $tipoProductoId Filtro por tipo de producto.
     * @param string|null $categoria Filtro parcial por nombre.
     * @return Collection<int, Categoria>
     */
    public function listar($tipoProductoId = null, ?string $categoria = null): Collection
    {
        return Categoria::with('tipoProducto')
            ->tipoProductoId($tipoProductoId)
            ->categoria($categoria)
            ->get();
    }

    /**
     * Obtiene los tipos de producto para filtros y formularios.
     *
     * @return Collection<int, TipoProducto>
     */
    public function tiposProducto(): Collection
    {
        return TipoProducto::all();
    }

    /**
     * Crea una categoría.
     *
     * @param array<string, mixed> $datos Campos validados.
     * @return Categoria Categoría creada.
     *
     * @throws RuntimeException Si no se pudo crear.
     */
    public function crear(array $datos): Categoria
    {
        $categoria = Categoria::create($datos);

        if (!$categoria) {
            throw new RuntimeException('Hubo un problema al momento de realizar la operación');
        }

        return $categoria;
    }

    /**
     * Actualiza una categoría.
     *
     * @param Categoria $categoria Categoría a actualizar.
     * @param array<string, mixed> $datos Campos validados.
     * @return void
     *
     * @throws RuntimeException Si falla la actualización.
     */
    public function actualizar(Categoria $categoria, array $datos): void
    {
        if (!$categoria->update($datos)) {
            throw new RuntimeException('Hubo un problema al momento de realizar la operación');
        }
    }

    /**
     * Elimina una categoría.
     *
     * @param Categoria $categoria Categoría a eliminar.
     * @return void
     *
     * @throws RuntimeException Si falla la eliminación.
     */
    public function eliminar(Categoria $categoria): void
    {
        if (!$categoria->delete()) {
            throw new RuntimeException('Hubo un problema al momento de realizar la operación');
        }
    }
}
