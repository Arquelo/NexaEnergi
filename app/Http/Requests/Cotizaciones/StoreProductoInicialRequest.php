<?php

namespace App\Http\Requests\Cotizaciones;

use App\Models\Cotizaciones\Producto;
use App\Models\Cotizaciones\ProductoInicial;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

/**
 * Valida el alta de un producto inicial de cotización.
 *
 * El producto debe existir y no estar ya registrado como inicial.
 */
class StoreProductoInicialRequest extends FormRequest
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
     * Reglas de validación para producto inicial.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'producto_id' => [
                'required',
                Rule::exists(Producto::class, 'id'),
                Rule::unique(ProductoInicial::class, 'producto_id'),
            ],
            'sincroniza_con_paneles' => ['required', 'boolean'],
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
