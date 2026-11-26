<?php

namespace App\Models\Cotizaciones;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Modelo Eloquent de servicios del catálogo de cotizaciones.
 *
 * Persiste nombre, descripción, imagen, orden y scopes de filtrado.
 * El listado y la actualización viven en ServicioService.
 */
class Servicio extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'cot_servicios';
    protected $guarded = [];

    protected $casts = [
        'orden' => 'integer',
    ];

    /**
     * Relación con los registros pivote de este servicio en cotizaciones.
     *
     * @return HasMany
     */
    public function cotizacionServicios(): HasMany
    {
        return $this->hasMany(CotizacionServicio::class, 'servicio_id');
    }

    /**
     * Filtra por nombre de servicio parcial (LIKE).
     *
     * Si $servicio es null o cadena vacía, no altera la consulta.
     *
     * @param Builder $query Consulta base.
     * @param string|null $servicio Texto a buscar en servicio.
     * @return Builder
     */
    public function scopeServicio(Builder $query, ?string $servicio = null): Builder
    {
        if ($servicio === null || $servicio === '') {
            return $query;
        }

        return $query->where('servicio', 'like', '%' . $servicio . '%');
    }

    /**
     * Filtra por descripción parcial (LIKE).
     *
     * Si $descripcion es null o cadena vacía, no altera la consulta.
     *
     * @param Builder $query Consulta base.
     * @param string|null $descripcion Texto a buscar en descripcion.
     * @return Builder
     */
    public function scopeDescripcion(Builder $query, ?string $descripcion = null): Builder
    {
        if ($descripcion === null || $descripcion === '') {
            return $query;
        }

        return $query->where('descripcion', 'like', '%' . $descripcion . '%');
    }

    /**
     * Relación con las cotizaciones que incluyen este servicio.
     *
     * @return BelongsToMany
     */
    public function cotizaciones(): BelongsToMany
    {
        return $this->belongsToMany(
            Cotizacion::class,
            'cot_cotizacion_servicios',
            'servicio_id',
            'cotizacion_id'
        )->withTimestamps();
    }

    /**
     * Guarda la imagen del servicio en disco local.
     *
     * Reemplaza el archivo previo si existía; el nombre se basa en el id del servicio.
     *
     * @param UploadedFile $file Archivo de imagen subido.
     * @return string Ruta relativa en el disco local.
     */
    public function subirImagen(UploadedFile $file): string
    {
        $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'jpg');
        $rutaRelativa = "servicios/{$this->id}.{$extension}";

        if ($this->imagen && Storage::disk('local')->exists($this->imagen)) {
            Storage::disk('local')->delete($this->imagen);
        }

        Storage::disk('local')->put($rutaRelativa, file_get_contents($file->getRealPath()));

        return $rutaRelativa;
    }
}
