<?php

namespace App\Models\Cotizaciones;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

/**
 * Modelo Eloquent de cotizaciones solares.
 *
 * Persiste datos de cotización, relaciones, scopes y operaciones ligadas al registro.
 * Los cálculos de negocio viven en CotizacionCalculoService.
 */
class Cotizacion extends Model
{
    use HasFactory;

    protected $table = 'cot_cotizaciones';
    protected $guarded = [];
    protected $casts = ['consumo' => 'array'];

    /**
     * Filtra por ID de cotización.
     *
     * Si $id es null o cadena vacía, no altera la consulta.
     *
     * @param Builder $query Consulta base.
     * @param mixed $id Identificador de la cotización.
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
     * Relación con el cliente de la cotización.
     *
     * @return BelongsTo
     */
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    /**
     * Relación con la tarifa aplicada a la cotización.
     *
     * @return BelongsTo
     */
    public function tarifa(): BelongsTo
    {
        return $this->belongsTo(Tarifa::class, 'tarifa_id');
    }

    /**
     * Relación con los productos incluidos en la cotización.
     *
     * @return HasMany
     */
    public function productos(): HasMany
    {
        return $this->hasMany(CotizacionProducto::class, 'cotizacion_id');
    }

    /**
     * Relación con los registros pivote de servicios de la cotización.
     *
     * @return HasMany
     */
    public function cotizacionServicios(): HasMany
    {
        return $this->hasMany(CotizacionServicio::class, 'cotizacion_id');
    }

    /**
     * Relación con los servicios del catálogo asociados a la cotización.
     *
     * @return BelongsToMany
     */
    public function servicios(): BelongsToMany
    {
        return $this->belongsToMany(
            Servicio::class,
            'cot_cotizacion_servicios',
            'cotizacion_id',
            'servicio_id'
        )->withTimestamps();
    }

    /**
     * Sube un archivo local al disco público bajo la carpeta de la cotización.
     *
     * Copia el contenido del archivo en storage/app/public/{folder}/{id}/{nombre}
     * y retorna la ruta relativa guardada.
     *
     * @param string $rutaLocal Ruta absoluta del archivo temporal a subir.
     * @param string $folder Carpeta base dentro del disco public (ej. cotizaciones).
     * @return string Ruta relativa del archivo en el disco public.
     */
    public function subirArchivo($rutaLocal, $folder)
    {
        $id = $this->id;
        $path = "{$folder}/{$id}/";
        $name = basename($rutaLocal);
        $fullPath = $path . $name;

        if (!is_file($rutaLocal)) {
            throw new \RuntimeException("Archivo local no encontrado: {$rutaLocal}");
        }

        $ok = Storage::disk('public')->put($fullPath, file_get_contents($rutaLocal));
        if ($ok === false) {
            throw new \RuntimeException("No se pudo guardar el archivo en storage: {$fullPath}");
        }

        return $fullPath;
    }

    /**
     * Asigna fechas de vigencia al crear una cotización.
     *
     * Define fecha_inicial como hoy y fecha_final a 30 días.
     *
     * @return void
     */
    protected static function booted()
    {
        static::creating(function ($model) {
            $model->fecha_inicial = now()->toDateString();
            $model->fecha_final = now()->addDays(30)->toDateString();
        });
    }

    /**
     * Calcula subtotal, IVA, ahorro por descuento y total de la cotización.
     *
     * Recorre productos cotizados; el ahorro solo aplica si el cliente tiene
     * descuento activo. Se mantiene en el modelo por ser resumen de sus líneas.
     *
     * @return array{subtotal: float, iva: float, ahorro: float, total: float}
     */
    public function calcularTotales()
    {
        $this->loadMissing('productos.productos');
        $subtotal = 0;
        $ahorro = 0;

        foreach ($this->productos as $item) {
            $ahorro_por_producto = $item->productos->calcularPrecio() - $item->precio_unitario;
            $subtotal += $item->precio_unitario * $item->cantidad;

            $ahorro_productos = $ahorro_por_producto * $item->cantidad;
            $ahorro += $ahorro_productos <= 0 ? 0 : $ahorro_productos;
        }
        $iva = $subtotal * 0.16;
        $aplica_descuento = $this->cliente->descuento === true;
        $total = ($subtotal + $iva) - ($aplica_descuento ? $ahorro : 0);
        return [
            "subtotal" => round($subtotal, 2),
            "iva" => round($iva, 2),
            "ahorro" => $aplica_descuento ? round($ahorro, 2) : 0,
            "total" => round($total, 2)
        ];
    }
}
