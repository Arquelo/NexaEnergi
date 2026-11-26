<?php

namespace App\Http\Requests\Cotizaciones;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

/**
 * Valida la configuración PDF empresarial de una tarifa.
 *
 * Incluye descripción, límite de demanda y banderas de secciones del PDF.
 */
class UpdateTarifaPdfEmpresarialRequest extends FormRequest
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
     * Reglas de validación para detalle PDF empresarial.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'descripcion_siglas' => ['required', 'string'],
            'limite_demanda_kw' => ['nullable', 'numeric'],
            'mostrar_mensaje_promocional' => ['required', 'boolean'],
            'mostrar_demanda_poca_tension' => ['required', 'boolean'],
            'mostrar_demanda_media_tension' => ['required', 'boolean'],
            'mostrar_demanda_alta_tension' => ['required', 'boolean'],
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
