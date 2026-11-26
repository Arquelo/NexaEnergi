<?php

namespace App\Http\Requests\Cotizaciones;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

/**
 * Valida la actualización de un servicio del catálogo.
 *
 * Exige nombre, descripción y orden; la imagen es opcional.
 */
class UpdateServicioRequest extends FormRequest
{
    /**
     * Autoriza la petición.
     *
     * @return bool Siempre true en este flujo.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Reglas de validación para actualizar un servicio.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'servicio' => ['required', 'string', 'max:255'],
            'descripcion' => ['required', 'string', 'max:255'],
            'orden' => ['required', 'integer', 'min:0'],
            'imagen' => ['nullable', 'image', 'max:10240'],
        ];
    }

    /**
     * Devuelve el error de validación en el formato JSON del proyecto.
     *
     * @param Validator $validator Validador con los errores.
     * @return void
     */
    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(response()->json([
            'message' => 'Error al procesar los datos',
            'details' => implode('<br>', $validator->errors()->all()),
        ], 400));
    }
}
