<?php

namespace App\Http\Requests\Cotizaciones;

use App\Models\Cotizaciones\Cliente;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

/**
 * Valida el alta de un cliente en el catálogo.
 *
 * Incluye datos de contacto, descuento, vigencia e imagen opcional.
 */
class StoreClienteRequest extends FormRequest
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
     * Reglas de validación para crear un cliente.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string'],
            'telefono' => ['required', 'string', Rule::unique(Cliente::class, 'telefono')],
            'correo' => ['nullable', 'string'],
            'servicio_cfe' => ['nullable', 'string'],
            'instalacion_prevista' => ['nullable', 'image', 'max:10240'],
            'descuento' => ['required', 'numeric', 'in:1,0'],
            'fecha_expiracion' => ['required', 'date'],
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
