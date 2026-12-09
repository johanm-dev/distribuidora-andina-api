<?php

namespace App\Services;

use App\Models\Pedido;
use App\Models\Producto;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PedidoService
{
    /**
     * Crea un pedido consolidando ítems duplicados, validando disponibilidad
     * y descontando el inventario dentro de una transacción atómica.
     *
     * @param  array<int, array{producto_id: int, cantidad: int}>  $items
     */
    public function crearPedido(int $clienteId, int $vendedorId, array $items): Pedido
    {
        $consolidados = [];
        foreach ($items as $item) {
            $productoId = (int) ($item['producto_id'] ?? 0);
            $cantidad = (int) ($item['cantidad'] ?? 0);

            if ($productoId <= 0 || $cantidad <= 0) {
                continue;
            }

            $consolidados[$productoId] = ($consolidados[$productoId] ?? 0) + $cantidad;
        }

        if (empty($consolidados)) {
            throw ValidationException::withMessages([
                'items' => 'Debes seleccionar al menos un producto con cantidad mayor a cero.',
            ]);
        }

        // Ordenar por ID evita interbloqueos (deadlocks) cuando dos pedidos bloquean los mismos productos
        ksort($consolidados);

        return DB::transaction(function () use ($clienteId, $vendedorId, $consolidados) {
            $pedido = Pedido::create([
                'cliente_id' => $clienteId,
                'user_id' => $vendedorId,
                'estado' => 'pendiente',
                'total_cop' => 0,
            ]);

            $total = 0;

            foreach ($consolidados as $productoId => $cantidad) {
                $producto = Producto::lockForUpdate()->findOrFail($productoId);

                if (! $producto->activo) {
                    throw ValidationException::withMessages([
                        'items' => "El producto '{$producto->nombre}' está inactivo y no se puede pedir.",
                    ]);
                }

                if ($producto->stock < $cantidad) {
                    throw ValidationException::withMessages([
                        'items' => "Stock insuficiente de '{$producto->nombre}' (disponible: {$producto->stock}, solicitado: {$cantidad}).",
                    ]);
                }

                $producto->decrement('stock', $cantidad);

                $pedido->detalles()->create([
                    'producto_id' => $producto->id,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $producto->precio_cop,
                ]);

                $total += $producto->precio_cop * $cantidad;
            }

            $pedido->update(['total_cop' => $total]);

            return $pedido->load(['cliente', 'detalles.producto']);
        });
    }

    /**
     * Cambia el estado de un pedido respetando la máquina de estados del negocio.
     * Si el pedido pasa a 'cancelado', devuelve automáticamente el stock al inventario.
     */
    public function cambiarEstado(Pedido $pedido, string $nuevoEstado): Pedido
    {
        if ($pedido->estado === $nuevoEstado) {
            return $pedido->load(['cliente', 'detalles.producto']);
        }

        if (! $pedido->puedeTransicionarA($nuevoEstado)) {
            $permitidos = $pedido->transicionesPermitidas();
            $mensaje = empty($permitidos)
                ? "El pedido #{$pedido->id} está en estado final '{$pedido->estado}' y no puede modificarse."
                : "No se puede pasar el pedido #{$pedido->id} de '{$pedido->estado}' a '{$nuevoEstado}'. Transiciones permitidas: " . implode(', ', $permitidos) . '.';

            throw ValidationException::withMessages([
                'estado' => $mensaje,
            ]);
        }

        return DB::transaction(function () use ($pedido, $nuevoEstado) {
            if ($nuevoEstado === 'cancelado') {
                $detalles = $pedido->detalles()->orderBy('producto_id')->get();
                foreach ($detalles as $detalle) {
                    $producto = Producto::lockForUpdate()->find($detalle->producto_id);
                    if ($producto) {
                        $producto->increment('stock', $detalle->cantidad);
                    }
                }
            }

            $pedido->update(['estado' => $nuevoEstado]);

            return $pedido->fresh(['cliente', 'detalles.producto']);
        });
    }
}
