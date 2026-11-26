<?php

namespace App\Services\Cotizaciones;

use App\Models\Cotizaciones\Categoria;
use App\Models\Cotizaciones\Moneda;
use App\Models\Cotizaciones\Producto;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use RuntimeException;

/**
 * Gestiona el catálogo de productos.
 *
 * Incluye listado con filtros, datos de formularios, CRUD y subida de foto.
 */
class ProductoService
{
    /**
     * Lista productos aplicando filtros opcionales.
     *
     * @param string|null $producto Filtro parcial por nombre.
     * @param string|null $caracteristicas Filtro parcial por características.
     * @param string|null $marca Filtro parcial por marca.
     * @param mixed $categoriaId Filtro por categoría.
     * @param mixed $monedaId Filtro por moneda.
     * @return Collection<int, Producto>
     */
    public function listar(
        ?string $producto = null,
        ?string $caracteristicas = null,
        ?string $marca = null,
        $categoriaId = null,
        $monedaId = null
    ): Collection {
        return Producto::with('categoria', 'moneda')
            ->producto($producto)
            ->caracteristicas($caracteristicas)
            ->marca($marca)
            ->categoriaId($categoriaId)
            ->monedaId($monedaId)
            ->get();
    }

    /**
     * Obtiene monedas y categorías para filtros del índice.
     *
     * @return array{monedas: Collection, categorias: Collection}
     */
    public function datosFiltrosIndex(): array
    {
        return [
            'monedas' => Moneda::all(),
            'categorias' => Categoria::all(),
        ];
    }

    /**
     * Obtiene monedas y categorías (con tipo) para formularios create/edit.
     *
     * @return array{monedas: Collection, categorias: Collection}
     */
    public function datosFormulario(): array
    {
        return [
            'monedas' => Moneda::all(),
            'categorias' => Categoria::with('tipoProducto')->get(),
        ];
    }

    /**
     * Crea un producto y opcionalmente sube su foto.
     *
     * @param array<string, mixed> $datos Campos validados.
     * @param UploadedFile|null $foto Imagen opcional.
     * @return Producto Producto creado.
     */
    public function crear(array $datos, ?UploadedFile $foto = null): Producto
    {
        $producto = Producto::create(collect($datos)->except('foto')->toArray());

        if ($foto) {
            $ruta = $producto->subirArchivo($foto, 'productos');
            $producto->update(['foto' => $ruta]);
        }

        return $producto;
    }

    /**
     * Actualiza un producto y opcionalmente reemplaza su foto.
     *
     * @param Producto $producto Producto a actualizar.
     * @param array<string, mixed> $datos Campos validados.
     * @param UploadedFile|null $foto Nueva imagen opcional.
     * @return void
     */
    public function actualizar(Producto $producto, array $datos, ?UploadedFile $foto = null): void
    {
        $producto->update(collect($datos)->except('foto')->toArray());

        if ($foto) {
            $ruta = $producto->subirArchivo($foto, 'productos');
            $producto->update(['foto' => $ruta]);
        }
    }

    /**
     * Elimina un producto del catálogo.
     *
     * @param Producto $producto Producto a eliminar.
     * @return void
     *
     * @throws RuntimeException Si falla la eliminación.
     */
    public function eliminar(Producto $producto): void
    {
        if (!$producto->delete()) {
            throw new RuntimeException('Hubo un problema al momento de realizar la operación');
        }
    }
}
