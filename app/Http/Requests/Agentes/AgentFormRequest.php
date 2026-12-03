<?php

namespace App\Http\Requests\Agentes;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Log;

/**
 * Base de validación para el API de agentes (errores en JSON estructurado).
 */
abstract class AgentFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function failedValidation(Validator $validator): void
    {
        Log::channel('agentes')->error(static::class . '@failedValidation', [
            'resultado' => 'error',
            'http_status' => 422,
            'request' => $this->all(),
            'response' => [
                'message' => 'Error de validación',
                'errors' => $validator->errors()->toArray(),
            ],
        ]);

        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'Error de validación',
            'errors' => $validator->errors(),
        ], 422));
    }
}
