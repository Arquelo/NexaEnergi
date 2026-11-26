<?php

namespace App\Http\Requests\Cotizaciones;

use App\Models\Cotizaciones\Tarifa;
use App\Models\Cotizaciones\TipoTarifa;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

/**
 * Valida el alta de una tarifa en el catálogo.
 *
 * Exige nombre único, costos, tipo de tarifa y bandera DAC.
 */
class StoreTarifaRequest extends FormRequest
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
     * Reglas de validación para crear una tarifa.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'tarifa' => ['required', 'string', Rule::unique(Tarifa::class, 'tarifa')],
            'costo' => ['required', 'numeric'],
            'pago_anual' => ['required', 'numeric'],
            'pago_bimestral' => ['required', 'numeric'],
            'tipo_tarifa_id' => ['required', 'numeric', Rule::exists(TipoTarifa::class, 'id')],
            'aplica_informacion_dac' => ['required', 'bool'],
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
