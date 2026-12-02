<?php

namespace App\Http\Requests\Azure;

use App\Models\Azure\Conversacion;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

/**
 * Valida el envío de un mensaje al agente Azure AI.
 *
 * Exige mensaje no vacío y permite continuar un hilo con conversacion_id local.
 */
class ChatAgentRequest extends FormRequest
{
    /**
     * Autoriza la petición.
     *
     * @return bool Siempre true; la ruta ya exige autenticación.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Reglas de validación para el chat del agente.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'message' => [
                'required',
                'string',
                'min:1',
                'max:8000',
            ],
            'conversacion_id' => [
                'nullable',
                'integer',
                Rule::exists(Conversacion::class, 'id'),
            ],
        ];
    }

    /**
     * Mensajes de validación en español.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'message.required' => 'Escribe un mensaje para el asistente.',
            'message.min' => 'El mensaje no puede estar vacío.',
            'message.max' => 'El mensaje supera el límite permitido.',
            'conversacion_id.exists' => 'La conversación indicada no existe.',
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
