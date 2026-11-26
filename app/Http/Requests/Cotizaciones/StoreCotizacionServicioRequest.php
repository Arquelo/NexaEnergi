<?php

namespace App\Http\Requests\Cotizaciones;

use App\Models\Cotizaciones\Cotizacion;
use App\Models\Cotizaciones\CotizacionServicio;
use App\Models\Cotizaciones\Servicio;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

/**
 * Valida el alta de un servicio en una cotización.
 *
 * Asegura servicio único por cotización y existencia de ambos registros.
 */
class StoreCotizacionServicioRequest extends FormRequest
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
     * Reglas de validación para asociar un servicio a la cotización.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'cotizacion_id' => ['required', 'integer', Rule::exists(Cotizacion::class, 'id')],
            'servicio_id' => [
                'required',
                'integer',
                Rule::exists(Servicio::class, 'id'),
                Rule::unique(CotizacionServicio::class, 'servicio_id')
                    ->where('cotizacion_id', $this->input('cotizacion_id')),
            ],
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
