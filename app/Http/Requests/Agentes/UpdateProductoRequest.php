<?php

namespace App\Http\Requests\Agentes;

use App\Models\Cotizaciones\Categoria;
use App\Models\Cotizaciones\Moneda;
use App\Models\Cotizaciones\Producto;
use Illuminate\Validation\Rule;

class UpdateProductoRequest extends AgentFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var Producto|null $producto */
        $producto = $this->route('producto');
        $hasRouteModel = $producto instanceof Producto;

        return [
            'buscar_producto' => [$hasRouteModel ? 'sometimes' : 'required_without_all:buscar_marca,id', 'nullable', 'string'],
            'buscar_marca' => ['sometimes', 'nullable', 'string'],
            'id' => [$hasRouteModel ? 'sometimes' : 'required_without_all:buscar_producto,buscar_marca', 'nullable', 'integer'],
            'producto' => ['sometimes', 'required', 'string'],
            'caracteristicas' => ['sometimes', 'required', 'string'],
            'precio_mxn' => ['sometimes', 'required', 'numeric'],
            'precio_usd' => ['sometimes', 'required', 'numeric'],
            'moneda_id' => ['sometimes', 'required', Rule::exists(Moneda::class, 'id')],
            'buscar_moneda' => ['sometimes', 'nullable', 'string'],
            'descuento' => ['sometimes', 'required', 'integer'],
            'marca' => ['sometimes', 'required', 'string'],
            'capacidad' => ['sometimes', 'required', 'numeric'],
            'categoria_id' => ['sometimes', 'required', Rule::exists(Categoria::class, 'id')],
            'buscar_categoria' => ['sometimes', 'nullable', 'string'],
            'consumo_bimestral' => ['sometimes', 'required', 'numeric'],
            'orden' => ['sometimes', 'required', 'numeric'],
        ];
    }
}
