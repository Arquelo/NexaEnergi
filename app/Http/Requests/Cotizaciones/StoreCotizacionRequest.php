<?php

namespace App\Http\Requests\Cotizaciones;

use App\Models\Cotizaciones\Cliente;
use App\Models\Cotizaciones\Cotizacion;
use App\Models\Cotizaciones\Tarifa;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class StoreCotizacionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cliente_id' => ['required', Rule::exists(Cliente::class, 'id')],
            'telefono' => ['required', 'string'],
            'correo' => ['nullable', 'email'],
            'direccion' => ['required', 'string'],
            'numero_servicio' => ['required', 'string', Rule::unique(Cotizacion::class, 'numero_servicio')],
            'tarifa_id' => ['required', Rule::exists(Tarifa::class, 'id')],
            'recibo_id' => ['required', 'in:1,2'],
            'consumo' => ['required', 'array', 'min:1'],
            'consumo.*' => ['required', 'numeric', 'min:0'],
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(response()->json([
            'message' => 'Error al procesar los datos',
            'details' => implode('<br>', $validator->errors()->all()),
        ], 400));
    }
}
