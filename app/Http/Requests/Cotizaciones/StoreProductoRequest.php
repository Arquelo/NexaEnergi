<?php

namespace App\Http\Requests\Cotizaciones;

use App\Models\Cotizaciones\Categoria;
use App\Models\Cotizaciones\Moneda;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

/**
 * Valida el alta de un producto del catálogo.
 *
 * Incluye precios, moneda, categoría, capacidad y foto opcional.
 */
class StoreProductoRequest extends FormRequest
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
     * Reglas de validación para crear un producto.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'producto' => ['required', 'string'],
            'foto' => ['nullable', 'image', 'max:10000'],
            'caracteristicas' => ['required', 'string'],
            'precio_mxn' => ['required', 'numeric'],
            'precio_usd' => ['required', 'numeric'],
            'moneda_id' => ['required', Rule::exists(Moneda::class, 'id')],
            'descuento' => ['required', 'integer'],
            'marca' => ['required', 'string'],
            'capacidad' => ['required', 'numeric'],
            'categoria_id' => ['required', Rule::exists(Categoria::class, 'id')],
            'consumo_bimestral' => ['required', 'numeric'],
            'orden' => ['required', 'numeric'],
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
