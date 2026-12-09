<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Producto extends Model
{
    use HasFactory;

    public const UMBRAL_STOCK_BAJO = 15;

    protected $fillable = [
        'nombre',
        'sku',
        'precio_cop',
        'stock',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'precio_cop' => 'float',
            'stock' => 'integer',
            'activo' => 'boolean',
        ];
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(DetallePedido::class, 'producto_id');
    }

    public function tieneStockBajo(): bool
    {
        return $this->stock > 0 && $this->stock <= self::UMBRAL_STOCK_BAJO;
    }

    public function disponibleParaPedido(): bool
    {
        return $this->activo && $this->stock > 0;
    }

    /**
     * Aplica filtros lógicos de búsqueda, precio, stock, estado y ordenamiento.
     *
     * @param  array<string, mixed>  $filtros
     */
    public function scopeFiltrar(Builder $query, array $filtros): Builder
    {
        if (! empty($filtros['buscar'])) {
            $termino = trim((string) $filtros['buscar']);
            $query->where(function (Builder $q) use ($termino) {
                $q->where('nombre', 'like', "%{$termino}%")
                    ->orWhere('sku', 'like', "%{$termino}%");
            });
        }

        if (isset($filtros['precio_min']) && $filtros['precio_min'] !== '' && is_numeric($filtros['precio_min'])) {
            $query->where('precio_cop', '>=', (float) $filtros['precio_min']);
        }

        if (isset($filtros['precio_max']) && $filtros['precio_max'] !== '' && is_numeric($filtros['precio_max'])) {
            $query->where('precio_cop', '<=', (float) $filtros['precio_max']);
        }

        if (! empty($filtros['solo_con_stock']) && filter_var($filtros['solo_con_stock'], FILTER_VALIDATE_BOOLEAN)) {
            $query->where('stock', '>', 0);
        }

        if (isset($filtros['activo']) && $filtros['activo'] !== '') {
            $query->where('activo', filter_var($filtros['activo'], FILTER_VALIDATE_BOOLEAN));
        }

        return match ($filtros['orden'] ?? 'nombre') {
            'precio_asc' => $query->orderBy('precio_cop', 'asc'),
            'precio_desc' => $query->orderBy('precio_cop', 'desc'),
            'stock_asc' => $query->orderBy('stock', 'asc'),
            'stock_desc' => $query->orderBy('stock', 'desc'),
            'recientes' => $query->orderByDesc('id'),
            default => $query->orderBy('nombre', 'asc'),
        };
    }
}
