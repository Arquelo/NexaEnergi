<?php

namespace App\Http\Requests\Cotizaciones;

use App\Models\Cotizaciones\Categoria;
use App\Models\Cotizaciones\TipoProducto;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

/**
 * Valida la actualización de una categoría de producto.
 *
 * Ignora el registro actual en la unicidad del nombre.
 */
class UpdateCategoriaRequest extends FormRequest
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
     * Reglas de validación para actualizar una categoría.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var Categoria $categoria */
        $categoria = $this->route('Categoría');

        return [
            'categoria' => ['required', 'string', Rule::unique(Categoria::class, 'categoria')->ignore($categoria->id)],
            'tipo_producto_id' => ['required', 'string', Rule::exists(TipoProducto::class, 'id')],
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
