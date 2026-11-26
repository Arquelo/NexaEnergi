<?php

namespace App\Http\Requests\Cotizaciones;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

/**
 * Valida la actualización de un detalle de consumo de tarifa.
 *
 * Campos de consumo básico, intermedios y excedente son opcionales numéricos.
 */
class UpdateTarifaDetalleRequest extends FormRequest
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
     * Reglas de validación para detalle de tarifa.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'consumo_basico' => ['nullable', 'numeric'],
            'consumo_intermedio_bajo' => ['nullable', 'numeric'],
            'consumo_intermedio_alto' => ['nullable', 'numeric'],
            'consumo_excedente' => ['nullable', 'numeric'],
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
