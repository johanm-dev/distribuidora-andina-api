<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PedidoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'cliente_id' => $this->cliente_id,
            'cliente' => new ClienteResource($this->whenLoaded('cliente')),
            'vendedor_id' => $this->user_id,
            'estado' => $this->estado,
            'total_cop' => $this->total_cop,
            'detalles' => DetallePedidoResource::collection($this->whenLoaded('detalles')),
            'creado_en' => $this->created_at?->toIso8601String(),
        ];
    }
}
