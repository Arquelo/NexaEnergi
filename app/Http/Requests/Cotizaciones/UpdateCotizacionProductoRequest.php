<?php

namespace App\Http\Requests\Cotizaciones;

use App\Models\Cotizaciones\CotizacionProducto;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

/**
 * Valida la actualización de un producto dentro de una cotización.
 *
 * Ignora el registro actual en la unicidad de producto_id por cotización.
 */
class UpdateCotizacionProductoRequest extends FormRequest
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
     * Reglas de validación para actualizar el producto cotizado.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var CotizacionProducto $producto */
        $producto = $this->route('Producto');

        return [
            'producto_id' => [
                'required',
                'integer',
                Rule::unique(CotizacionProducto::class, 'producto_id')
                    ->ignore($producto->id)
                    ->where('cotizacion_id', $producto->cotizacion_id),
            ],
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
