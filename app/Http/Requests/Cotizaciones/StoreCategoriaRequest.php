<?php

namespace App\Http\Requests\Cotizaciones;

use App\Models\Cotizaciones\Categoria;
use App\Models\Cotizaciones\TipoProducto;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

/**
 * Valida el alta de una categoría de producto.
 *
 * Exige nombre único y tipo de producto existente.
 */
class StoreCategoriaRequest extends FormRequest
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
     * Reglas de validación para crear una categoría.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'categoria' => [
                'required',
                'string',
                Rule::unique(Categoria::class, 'categoria')
            ],
            'tipo_producto_id' => [
                'required',
                'string',
                Rule::exists(TipoProducto::class, 'id')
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
