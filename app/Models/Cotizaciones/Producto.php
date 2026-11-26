<?php

namespace App\Models\Cotizaciones;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Modelo Eloquent de productos del catálogo.
 *
 * Persiste el producto, relaciones, scopes de filtrado y helpers de precio/archivo.
 * El CRUD de catálogo vive en ProductoService.
 */
class Producto extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'cot_productos';
    protected $guarded = [];

    protected $casts = [
        'precio_mxn' => 'float',
        'precio_usd' => 'float',
        'capacidad' => 'float',
        'consumo_bimestral' => 'float',
        'descuento' => 'integer',
        'orden' => 'integer',
    ];

    /**
     * Relación con la categoría del producto.
     *
     * @return BelongsTo
     */
    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    /**
     * Relación con la moneda de cotización del producto.
     *
     * @return BelongsTo
     */
    public function moneda(): BelongsTo
    {
        return $this->belongsTo(Moneda::class);
    }

    /**
     * Relación con la configuración de producto inicial (si aplica).
     *
     * @return HasOne
     */
    public function productoInicial(): HasOne
    {
        return $this->hasOne(ProductoInicial::class, 'producto_id', 'id');
    }

    /**
     * Filtra por nombre de producto parcial (LIKE).
     *
     * Si $producto es null o cadena vacía, no altera la consulta.
     *
     * @param Builder $query Consulta base.
     * @param string|null $producto Texto a buscar en producto.
     * @return Builder
     */
    public function scopeProducto(Builder $query, ?string $producto = null): Builder
    {
        if ($producto === null || $producto === '') {
            return $query;
        }

        return $query->where('producto', 'like', '%' . $producto . '%');
    }

    /**
     * Filtra por características parciales (LIKE).
     *
     * Si $caracteristicas es null o cadena vacía, no altera la consulta.
     *
     * @param Builder $query Consulta base.
     * @param string|null $caracteristicas Texto a buscar en caracteristicas.
     * @return Builder
     */
    public function scopeCaracteristicas(Builder $query, ?string $caracteristicas = null): Builder
    {
        if ($caracteristicas === null || $caracteristicas === '') {
            return $query;
        }

        return $query->where('caracteristicas', 'like', '%' . $caracteristicas . '%');
    }

    /**
     * Filtra por marca parcial (LIKE).
     *
     * Si $marca es null o cadena vacía, no altera la consulta.
     *
     * @param Builder $query Consulta base.
     * @param string|null $marca Texto a buscar en marca.
     * @return Builder
     */
    public function scopeMarca(Builder $query, ?string $marca = null): Builder
    {
        if ($marca === null || $marca === '') {
            return $query;
        }

        return $query->where('marca', 'like', '%' . $marca . '%');
    }

    /**
     * Filtra por categoría.
     *
     * Si $categoriaId es null o cadena vacía, no altera la consulta.
     *
     * @param Builder $query Consulta base.
     * @param mixed $categoriaId ID de categoría.
     * @return Builder
     */
    public function scopeCategoriaId(Builder $query, $categoriaId = null): Builder
    {
        if ($categoriaId === null || $categoriaId === '') {
            return $query;
        }

        return $query->where('categoria_id', $categoriaId);
    }

    /**
     * Filtra por moneda.
     *
     * Si $monedaId es null o cadena vacía, no altera la consulta.
     *
     * @param Builder $query Consulta base.
     * @param mixed $monedaId ID de moneda.
     * @return Builder
     */
    public function scopeMonedaId(Builder $query, $monedaId = null): Builder
    {
        if ($monedaId === null || $monedaId === '') {
            return $query;
        }

        return $query->where('moneda_id', $monedaId);
    }

    /**
     * Filtra por tipo de producto a través de la categoría.
     *
     * Si $tipoProductoId es null o cadena vacía, no altera la consulta.
     *
     * @param Builder $query Consulta base.
     * @param mixed $tipoProductoId ID de tipo de producto.
     * @return Builder
     */
    public function scopeTipoProductoId(Builder $query, $tipoProductoId = null): Builder
    {
        if ($tipoProductoId === null || $tipoProductoId === '') {
            return $query;
        }

        return $query->whereRelation('categoria', 'tipo_producto_id', $tipoProductoId);
    }

    /**
     * Filtra por ID del producto.
     *
     * Si $id es null o cadena vacía, no altera la consulta.
     *
     * @param Builder $query Consulta base.
     * @param mixed $id Identificador del producto.
     * @return Builder
     */
    public function scopeId(Builder $query, $id = null): Builder
    {
        if ($id === null || $id === '') {
            return $query;
        }

        return $query->where('id', $id);
    }

    /**
     * Guarda la foto del producto en el disco public.
     *
     * Usa el id del producto como nombre de archivo dentro de la carpeta indicada.
     *
     * @param UploadedFile|string $file Archivo subido o ruta legible.
     * @param string $folder Carpeta base en el disco public (ej. productos).
     * @return string Ruta relativa guardada en storage.
     */
    public function subirArchivo($file, string $folder): string
    {
        $path = "{$folder}/";
        $name = $this->id;
        $fullPath = $path . $name;
        Storage::disk('public')->put($fullPath, file_get_contents($file));

        return $fullPath;
    }

    /**
     * Calcula el precio del producto aplicando descuento del cliente si aplica.
     *
     * Toma MXN o USD según moneda_id; si el cliente tiene descuento activo
     * y el producto define porcentaje, lo aplica.
     *
     * @param Cliente $cliente Cliente de la cotización.
     * @return float Precio unitario redondeado a 2 decimales.
     */
    public function calcularPrecioCotizacion(Cliente $cliente): float
    {
        $precio = $this->calcularPrecio();

        if ($cliente->descuento && $this->descuento) {
            $precio = $precio * (1 - ($this->descuento / 100));
        }

        return round($precio, 2);
    }

    /**
     * Calcula el precio base del producto según su moneda.
     *
     * @return float Precio unitario sin descuento de cliente.
     */
    public function calcularPrecio(): float
    {
        $precio = $this->moneda_id == 1 ? $this->precio_mxn : $this->precio_usd;

        return round($precio, 2);
    }
}
