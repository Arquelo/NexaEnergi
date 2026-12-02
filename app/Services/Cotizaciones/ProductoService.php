<?php

namespace App\Services\Cotizaciones;

use App\Models\Cotizaciones\Categoria;
use App\Models\Cotizaciones\Moneda;
use App\Models\Cotizaciones\Producto;
use App\Services\Agentes\AgentModelResolver;
use App\Services\Agentes\AgentQueryOptions;
use App\Services\Agentes\AppliesAgentQuery;
use Illuminate\Database\Eloquent\Builder;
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
    use AppliesAgentQuery;

    public const AGENT_SORT_COLUMNS = [
        'id',
        'producto',
        'marca',
        'precio_mxn',
        'orden',
        'created_at',
        'updated_at',
    ];

    public function __construct(
        protected AgentModelResolver $agentModelResolver
    ) {}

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
     * @param array<string, mixed> $filtros
     * @return Collection<int, Producto>
     */
    public function buscarParaAgente(array $filtros): Collection
    {
        $options = AgentQueryOptions::fromArray($filtros, self::AGENT_SORT_COLUMNS);
        $query = $this->baseAgentQuery($filtros)->with(['categoria.tipoProducto', 'moneda']);

        return $this->applyAgentQuery($query, $options)->get();
    }

    /**
     * @param array<string, mixed> $criterios
     */
    public function resolverUnicoParaAgente(array $criterios): Producto
    {
        /** @var Producto */
        return $this->agentModelResolver->resolveUniqueOrFail(
            $this->baseAgentQuery($criterios),
            'producto'
        );
    }

    /**
     * @param array<string, mixed> $filtros
     */
    protected function baseAgentQuery(array $filtros): Builder
    {
        $query = Producto::query();

        if (! empty($filtros['id'])) {
            $query->where('id', $filtros['id']);
        }

        $producto = $filtros['buscar_producto'] ?? $filtros['producto'] ?? null;
        $caracteristicas = $filtros['buscar_caracteristicas'] ?? $filtros['caracteristicas'] ?? null;
        $marca = $filtros['buscar_marca'] ?? $filtros['marca'] ?? null;
        $categoriaId = $filtros['categoria_id'] ?? null;
        $monedaId = $filtros['moneda_id'] ?? null;
        $tipoProductoId = $filtros['tipo_producto_id'] ?? null;

        return $query
            ->producto($producto)
            ->caracteristicas($caracteristicas)
            ->marca($marca)
            ->categoriaId($categoriaId)
            ->monedaId($monedaId)
            ->tipoProductoId($tipoProductoId);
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
     * Resuelve categoría por id o nombre único.
     *
     * @param array<string, mixed> $datos
     */
    public function resolverCategoriaId(array $datos): ?int
    {
        if (! empty($datos['categoria_id'])) {
            return (int) $datos['categoria_id'];
        }

        $buscar = $datos['buscar_categoria'] ?? null;
        if ($buscar === null || $buscar === '') {
            return null;
        }

        /** @var Categoria $categoria */
        $categoria = $this->agentModelResolver->resolveUniqueOrFail(
            Categoria::query()->categoria($buscar),
            'categoría'
        );

        return (int) $categoria->id;
    }

    /**
     * Resuelve moneda por id o nombre único.
     *
     * @param array<string, mixed> $datos
     */
    public function resolverMonedaId(array $datos): ?int
    {
        if (! empty($datos['moneda_id'])) {
            return (int) $datos['moneda_id'];
        }

        $buscar = $datos['buscar_moneda'] ?? null;
        if ($buscar === null || $buscar === '') {
            return null;
        }

        /** @var Moneda $moneda */
        $moneda = $this->agentModelResolver->resolveUniqueOrFail(
            Moneda::query()->where('moneda', 'like', '%' . $buscar . '%'),
            'moneda'
        );

        return (int) $moneda->id;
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
