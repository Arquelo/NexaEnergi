<?php

namespace App\Http\Requests\Cotizaciones;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

/**
 * Valida la actualización de cargos DAC de una tarifa.
 *
 * Exige cargo mensual y cargo de energía numéricos.
 */
class UpdateTarifaInformacionDacRequest extends FormRequest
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
     * Reglas de validación para información DAC.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'cargo_mensual' => ['required', 'numeric'],
            'cargo_energia' => ['required', 'numeric'],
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
