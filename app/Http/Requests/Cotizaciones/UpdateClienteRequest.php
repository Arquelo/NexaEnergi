<?php

namespace App\Http\Requests\Cotizaciones;

use App\Models\Cotizaciones\Cliente;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

/**
 * Valida la actualización de un cliente del catálogo.
 *
 * Ignora el registro actual en la unicidad del teléfono.
 */
class UpdateClienteRequest extends FormRequest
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
     * Reglas de validación para actualizar un cliente.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var Cliente $cliente */
        $cliente = $this->route('Cliente');

        return [
            'nombre' => ['required', 'string'],
            'telefono' => ['required', 'string', Rule::unique(Cliente::class, 'telefono')->ignore($cliente->id)],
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
