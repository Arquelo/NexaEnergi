<?php

namespace App\Http\Resources\Agentes;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ServicioResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'servicio' => $this->servicio,
            'descripcion' => $this->descripcion,
            'orden' => (int) $this->orden,
            'tiene_imagen' => filled($this->imagen),
        ];
    }
}
