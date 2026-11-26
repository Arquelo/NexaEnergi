<?php

namespace App\Http\Resources\Cotizaciones;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClienteResource extends JsonResource
{
    /**
     * Usos: 1 -  CatClienteController@index.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            // Definición de campos base del cliente
            'id' => $this->id,
            'nombre' => $this->nombre ?? '',
            'telefono' => $this->telefono ?? '',
            'correo' => $this->correo ?? '',
            'servicio_cfe' => $this->servicio_cfe ?? '',
            'instalacion_prevista' => $this->instalacion_prevista ?? '',
            'imagen_url' => $this->instalacion_prevista
                ? route('cot_cat_clientes.instalacion_prevista', $this->id)
                : '',
            'fecha_expiracion' => $this->fecha_expiracion
                ? $this->fecha_expiracion->format('d/m/Y')
                : '',
            'descuento' => $this->descuento == 1 ? 'Activo' : 'Inactivo',
        ];
    }
}
