<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\User;
use App\Services\TrmService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CatalogoController extends Controller
{
    public function index(TrmService $trmService): View
    {
        $trm = $trmService->obtenerActual();
        $productos = Producto::where('activo', true)->orderBy('nombre')->get();
        $clientes = Cliente::orderBy('nombre')->get();
        $pedidos = Pedido::with(['cliente', 'detalles.producto'])->latest()->take(5)->get();

        return view('catalogo.index', compact('trm', 'productos', 'clientes', 'pedidos'));
    }

    public function registrarCliente(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:120',
            'nit_o_cedula' => 'required|string|max:30|unique:clientes,nit_o_cedula',
            'telefono' => 'required|string|max:20',
            'departamento' => 'required|string|max:80',
            'ciudad' => 'required|string|max:80',
            'direccion' => 'required|string|max:180',
        ]);

        $cliente = Cliente::create($datos);

        return redirect()
            ->route('catalogo.index')
            ->with('exito', "Cliente '{$cliente->nombre}' registrado correctamente. Ahora puedes seleccionarlo para hacer tu pedido.")
            ->with('cliente_seleccionado', $cliente->id);
    }

    public function crearPedido(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'cliente_id' => 'required|integer|exists:clientes,id',
            'cantidades' => 'required|array',
            'cantidades.*' => 'nullable|integer|min:0',
        ]);

        $items = collect($datos['cantidades'])
            ->filter(fn ($cantidad) => (int) $cantidad > 0)
            ->map(fn ($cantidad, $productoId) => [
                'producto_id' => (int) $productoId,
                'cantidad' => (int) $cantidad,
            ])
            ->values();

        if ($items->isEmpty()) {
            return redirect()
                ->route('catalogo.index')
                ->withInput()
                ->with('error_pedido', 'Debes indicar al menos 1 unidad de algún producto para hacer el pedido.');
        }

        $vendedor = User::first() ?? User::factory()->create();

        try {
            $pedido = DB::transaction(function () use ($datos, $items, $vendedor) {
                $pedido = Pedido::create([
                    'cliente_id' => $datos['cliente_id'],
                    'user_id' => $vendedor->id,
                    'estado' => 'pendiente',
                    'total_cop' => 0,
                ]);

                $total = 0;

                foreach ($items as $item) {
                    $producto = Producto::lockForUpdate()->findOrFail($item['producto_id']);

                    if ($producto->stock < $item['cantidad']) {
                        throw ValidationException::withMessages([
                            'stock' => "Stock insuficiente de {$producto->nombre} (disponible: {$producto->stock}).",
                        ]);
                    }

                    $producto->decrement('stock', $item['cantidad']);

                    $pedido->detalles()->create([
                        'producto_id' => $producto->id,
                        'cantidad' => $item['cantidad'],
                        'precio_unitario' => $producto->precio_cop,
                    ]);

                    $total += $producto->precio_cop * $item['cantidad'];
                }

                $pedido->update(['total_cop' => $total]);

                return $pedido;
            });
        } catch (ValidationException $e) {
            return redirect()
                ->route('catalogo.index')
                ->withInput()
                ->with('error_pedido', collect($e->errors())->flatten()->first());
        }

        return redirect()
            ->route('catalogo.index')
            ->with('exito', "¡Pedido #{$pedido->id} creado con éxito! Total: $" . number_format($pedido->total_cop, 0, ',', '.') . ' COP.');
    }

    public function cambiarEstadoPedido(Request $request, Pedido $pedido): RedirectResponse
    {
        $datos = $request->validate([
            'estado' => ['required', 'string', Rule::in(Pedido::ESTADOS)],
        ]);

        $pedido->update(['estado' => $datos['estado']]);

        return redirect()
            ->route('catalogo.index')
            ->with('exito', "Estado del pedido #{$pedido->id} actualizado a '{$pedido->estado}'.");
    }
}
