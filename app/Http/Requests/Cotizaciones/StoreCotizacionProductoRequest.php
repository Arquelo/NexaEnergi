<?php

namespace App\Http\Requests\Cotizaciones;

use App\Models\Cotizaciones\Cotizacion;
use App\Models\Cotizaciones\CotizacionProducto;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

/**
 * Valida el alta de un producto en una cotización.
 *
 * Asegura producto único por cotización, existencia de cotización
 * y valores mínimos de cantidad y precio unitario.
 */
class StoreCotizacionProductoRequest extends FormRequest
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
     * Reglas de validación para crear el producto cotizado.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'producto_id' => [
                'required',
                'integer',
                Rule::unique(CotizacionProducto::class, 'producto_id')
                    ->where('cotizacion_id', $this->input('cotizacion_id')),
            ],
            'cotizacion_id' => ['required', 'integer', Rule::exists(Cotizacion::class, 'id')],
            'cantidad' => ['required', 'integer', 'min:1'],
            'precio_unitario' => ['required', 'numeric', 'min:1'],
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
