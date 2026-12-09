<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pedido extends Model
{
    use HasFactory;

    public const ESTADOS = ['pendiente', 'confirmado', 'despachado', 'cancelado'];

    /**
     * Máquina de estados válida del negocio:
     * - pendiente  -> confirmado | cancelado
     * - confirmado -> despachado | cancelado
     * - despachado -> (estado final)
     * - cancelado  -> (estado final)
     */
    public const TRANSICIONES = [
        'pendiente' => ['confirmado', 'cancelado'],
        'confirmado' => ['despachado', 'cancelado'],
        'despachado' => [],
        'cancelado' => [],
    ];

    protected $fillable = [
        'cliente_id',
        'user_id',
        'estado',
        'total_cop',
    ];

    protected function casts(): array
    {
        return [
            'total_cop' => 'float',
        ];
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function vendedor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(DetallePedido::class, 'pedido_id');
    }

    /**
     * @return list<string>
     */
    public function transicionesPermitidas(): array
    {
        return self::TRANSICIONES[$this->estado] ?? [];
    }

    public function puedeTransicionarA(string $nuevoEstado): bool
    {
        return in_array($nuevoEstado, $this->transicionesPermitidas(), true);
    }

    public function esFinal(): bool
    {
        return empty($this->transicionesPermitidas());
    }

    /**
     * @param  array<string, mixed>  $filtros
     */
    public function scopeFiltrar(Builder $query, array $filtros): Builder
    {
        if (! empty($filtros['estado']) && in_array($filtros['estado'], self::ESTADOS, true)) {
            $query->where('estado', $filtros['estado']);
        }

        if (! empty($filtros['cliente_id']) && is_numeric($filtros['cliente_id'])) {
            $query->where('cliente_id', (int) $filtros['cliente_id']);
        }

        return $query;
    }
}
