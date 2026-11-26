<?php

namespace App\Models\Cotizaciones;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Modelo Eloquent de clientes de cotización.
 *
 * Persiste datos del cliente, relación con cotizaciones, scopes de filtrado
 * (nombre, correo, teléfono, servicio CFE) y helper de archivo de instalación
 * prevista. El CRUD vive en ClienteService.
 */
class Cliente extends Model
{
    use HasFactory;

    protected $table = 'cot_clientes';
    protected $guarded = [];

    protected $casts = [
        'descuento' => 'boolean',
        'fecha_expiracion' => 'date',
    ];

    /**
     * Relación con las cotizaciones del cliente.
     *
     * @return HasMany
     */
    public function cotizaciones(): HasMany
    {
        return $this->hasMany(Cotizacion::class, 'cliente_id');
    }

    /**
     * Filtra por nombre parcial (LIKE).
     *
     * Si $nombre es null o cadena vacía, no altera la consulta.
     *
     * @param Builder $query Consulta base.
     * @param string|null $nombre Texto a buscar en nombre.
     * @return Builder
     */
    public function scopeNombre(Builder $query, ?string $nombre = null): Builder
    {
        if ($nombre === null || $nombre === '') {
            return $query;
        }

        return $query->where('nombre', 'like', '%' . $nombre . '%');
    }

    /**
     * Filtra por correo parcial (LIKE).
     *
     * Si $correo es null o cadena vacía, no altera la consulta.
     *
     * @param Builder $query Consulta base.
     * @param string|null $correo Texto a buscar en correo.
     * @return Builder
     */
    public function scopeCorreo(Builder $query, ?string $correo = null): Builder
    {
        if ($correo === null || $correo === '') {
            return $query;
        }

        return $query->where('correo', 'like', '%' . $correo . '%');
    }

    /**
     * Filtra por teléfono parcial (LIKE).
     *
     * Si $telefono es null o cadena vacía, no altera la consulta.
     *
     * @param Builder $query Consulta base.
     * @param string|null $telefono Texto a buscar en teléfono.
     * @return Builder
     */
    public function scopeTelefono(Builder $query, ?string $telefono = null): Builder
    {
        if ($telefono === null || $telefono === '') {
            return $query;
        }

        return $query->where('telefono', 'like', '%' . $telefono . '%');
    }

    /**
     * Filtra por servicio CFE parcial (LIKE).
     *
     * Si $servicioCfe es null o cadena vacía, no altera la consulta.
     *
     * @param Builder $query Consulta base.
     * @param string|null $servicioCfe Texto a buscar en servicio_cfe.
     * @return Builder
     */
    public function scopeServicioCfe(Builder $query, ?string $servicioCfe = null): Builder
    {
        if ($servicioCfe === null || $servicioCfe === '') {
            return $query;
        }

        return $query->where('servicio_cfe', 'like', '%' . $servicioCfe . '%');
    }

    /**
     * Guarda la imagen de instalación prevista en disco local.
     *
     * Reemplaza el archivo previo si existía; el nombre se basa en el id del cliente.
     *
     * @param UploadedFile $file Archivo de imagen subido.
     * @return string Ruta relativa en el disco local.
     */
    public function subirInstalacionPrevista(UploadedFile $file): string
    {
        $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'jpg');
        $rutaRelativa = "clientes/{$this->id}.{$extension}";

        if ($this->instalacion_prevista && Storage::disk('local')->exists($this->instalacion_prevista)) {
            Storage::disk('local')->delete($this->instalacion_prevista);
        }

        Storage::disk('local')->put($rutaRelativa, file_get_contents($file->getRealPath()));

        return $rutaRelativa;
    }
}
