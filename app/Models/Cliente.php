<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cliente extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'nit_o_cedula',
        'telefono',
        'departamento',
        'ciudad',
        'direccion',
    ];

    public function pedidos(): HasMany
    {
        return $this->hasMany(Pedido::class, 'cliente_id');
    }

    /**
     * @param  array<string, mixed>  $filtros
     */
    public function scopeFiltrar(Builder $query, array $filtros): Builder
    {
        if (! empty($filtros['buscar'])) {
            $termino = trim((string) $filtros['buscar']);
            $query->where(function (Builder $q) use ($termino) {
                $q->where('nombre', 'like', "%{$termino}%")
                    ->orWhere('nit_o_cedula', 'like', "%{$termino}%")
                    ->orWhere('ciudad', 'like', "%{$termino}%");
            });
        }

        if (! empty($filtros['departamento'])) {
            $query->where('departamento', 'like', '%' . trim((string) $filtros['departamento']) . '%');
        }

        return $query->orderBy('nombre');
    }
}
