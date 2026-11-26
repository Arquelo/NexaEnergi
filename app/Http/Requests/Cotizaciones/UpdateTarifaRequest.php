<?php

namespace App\Http\Requests\Cotizaciones;

use App\Models\Cotizaciones\Tarifa;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

/**
 * Valida la actualización de una tarifa del catálogo.
 *
 * Ignora el registro actual en la unicidad del nombre.
 */
class UpdateTarifaRequest extends FormRequest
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
     * Reglas de validación para actualizar una tarifa.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var Tarifa $tarifa */
        $tarifa = $this->route('Tarifa');

        return [
            'tarifa' => ['required', 'string', Rule::unique(Tarifa::class, 'tarifa')->ignore($tarifa->id)],
            'costo' => ['required', 'numeric'],
            'pago_anual' => ['required', 'numeric'],
            'pago_bimestral' => ['required', 'numeric'],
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
