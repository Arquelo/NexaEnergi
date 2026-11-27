<?php

namespace App\Http\Resources\Agentes;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClienteResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nombre' => $this->nombre,
            'telefono' => $this->telefono,
            'correo' => $this->correo,
            'servicio_cfe' => $this->servicio_cfe,
            'descuento' => (bool) $this->descuento,
            'fecha_expiracion' => optional($this->fecha_expiracion)->format('Y-m-d'),
            'tiene_instalacion_prevista' => filled($this->instalacion_prevista),
            'created_at' => optional($this->created_at)?->toIso8601String(),
            'updated_at' => optional($this->updated_at)?->toIso8601String(),
        ];
    }
}
