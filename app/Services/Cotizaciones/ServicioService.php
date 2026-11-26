<?php

namespace App\Services\Cotizaciones;

use App\Models\Cotizaciones\Servicio;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Gestiona el catálogo de servicios.
 *
 * Incluye listado con filtros, actualización de datos/imagen
 * y respuesta del archivo almacenado. No expone alta ni baja.
 */
class ServicioService
{
    /**
     * Lista servicios aplicando filtros opcionales, ordenados por orden.
     *
     * @param string|null $servicio Filtro parcial por nombre del servicio.
     * @param string|null $descripcion Filtro parcial por descripción.
     * @return Collection<int, Servicio>
     */
    public function listar(?string $servicio = null, ?string $descripcion = null): Collection
    {
        return Servicio::query()
            ->servicio($servicio)
            ->descripcion($descripcion)
            ->orderBy('orden')
            ->get();
    }

    /**
     * Actualiza un servicio y opcionalmente reemplaza su imagen.
     *
     * @param Servicio $servicio Servicio a actualizar.
     * @param array<string, mixed> $datos Campos validados.
     * @param UploadedFile|null $imagen Nueva imagen opcional.
     * @return void
     *
     * @throws RuntimeException Si falla la actualización.
     */
    public function actualizar(Servicio $servicio, array $datos, ?UploadedFile $imagen = null): void
    {
        $actualizado = $servicio->update(collect($datos)->except('imagen')->toArray());

        if (!$actualizado) {
            throw new RuntimeException('Hubo un problema al momento de realizar la operación');
        }

        if ($imagen) {
            $ruta = $servicio->subirImagen($imagen);
            $servicio->update(['imagen' => $ruta]);
        }
    }

    /**
     * Devuelve la respuesta HTTP de la imagen del servicio.
     *
     * @param Servicio $servicio Servicio dueño del archivo.
     * @return StreamedResponse Respuesta del disco local.
     */
    public function responderImagen(Servicio $servicio): StreamedResponse
    {
        if (!$servicio->imagen || !Storage::disk('local')->exists($servicio->imagen)) {
            abort(404);
        }

        return Storage::disk('local')->response($servicio->imagen);
    }
}
