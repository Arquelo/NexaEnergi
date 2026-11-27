<?php

namespace App\Http\Resources\Agentes;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CotizacionResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'cliente_id' => $this->cliente_id,
            'cliente' => $this->whenLoaded('cliente', fn () => new ClienteResource($this->cliente)),
            'telefono' => $this->telefono,
            'correo' => $this->correo,
            'direccion' => $this->direccion,
            'numero_servicio' => $this->numero_servicio,
            'tarifa_id' => $this->tarifa_id,
            'tarifa' => $this->whenLoaded('tarifa', fn () => new TarifaResource($this->tarifa)),
            'recibo_id' => $this->recibo_id,
            'consumo' => $this->consumo,
            'total' => $this->total !== null ? (float) $this->total : null,
            'status_id' => $this->status_id,
            'pdf_path' => $this->pdf_path,
            'tiene_pdf' => filled($this->pdf_path),
            'fecha_inicial' => $this->fecha_inicial
                ? \Illuminate\Support\Carbon::parse($this->fecha_inicial)->format('Y-m-d')
                : null,
            'fecha_final' => $this->fecha_final
                ? \Illuminate\Support\Carbon::parse($this->fecha_final)->format('Y-m-d')
                : null,
            'productos' => $this->whenLoaded('productos', function () {
                return $this->productos->map(fn ($linea) => [
                    'id' => $linea->id,
                    'producto_id' => $linea->producto_id,
                    'producto' => $linea->productos?->producto,
                    'cantidad' => (int) $linea->cantidad,
                    'precio_unitario' => (float) $linea->precio_unitario,
                    'subtotal' => (float) $linea->cantidad * (float) $linea->precio_unitario,
                ]);
            }),
            'servicios' => $this->whenLoaded('servicios', function () {
                return $this->servicios->map(fn ($servicio) => [
                    'id' => $servicio->id,
                    'servicio' => $servicio->servicio,
                    'descripcion' => $servicio->descripcion,
                ]);
            }),
            'created_at' => optional($this->created_at)?->toIso8601String(),
            'updated_at' => optional($this->updated_at)?->toIso8601String(),
        ];
    }
}
