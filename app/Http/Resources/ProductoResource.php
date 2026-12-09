<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductoResource extends JsonResource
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
            'nombre' => $this->nombre,
            'sku' => $this->sku,
            'precio_cop' => $this->precio_cop,
            'stock' => $this->stock,
            'activo' => $this->activo,
            'creado_en' => $this->created_at?->toIso8601String(),
        ];
    }
}
