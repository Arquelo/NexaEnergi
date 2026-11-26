<?php

namespace App\Http\Requests\Cotizaciones;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

/**
 * Valida la configuración PDF residencial de una tarifa.
 *
 * Incluye kWh, promedios, temperatura y banderas de secciones del PDF.
 */
class UpdateTarifaPdfResidencialRequest extends FormRequest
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
     * Reglas de validación para detalle PDF residencial.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'kwh_mensuales' => ['nullable', 'numeric'],
            'kwh_anual' => ['nullable', 'numeric'],
            'promedio_consumo_mensual' => ['nullable', 'numeric'],
            'promedio_consumo_bimestral' => ['nullable', 'numeric'],
            'temperatura_promedio_verano' => ['nullable', 'numeric'],
            'mostrar_descripcion_tarifa_domestica' => ['required', 'boolean'],
            'subsidio_general' => ['required', 'boolean'],
            'subsidio_verano' => ['required', 'boolean'],
            'mostrar_detalles_generales' => ['required', 'boolean'],
            'mostrar_consumo_fijo_anual' => ['required', 'boolean'],
            'mostrar_consumo_temporada' => ['required', 'boolean'],
            'mostrar_detalles_fuera_verano' => ['required', 'boolean'],
            'mostrar_detalles_verano' => ['required', 'boolean'],
            'mostrar_precios' => ['required', 'boolean'],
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
