<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\CambiarEstadoPedidoRequest;
use App\Http\Requests\StoreClienteRequest;
use App\Http\Requests\StoreProductoRequest;
use App\Models\Cliente;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\User;
use App\Services\ColombiaGeoService;
use App\Services\PedidoService;
use App\Services\TrmService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CatalogoController extends Controller
{
    public function __construct(
        private readonly TrmService $trmService,
        private readonly ColombiaGeoService $geoService,
        private readonly PedidoService $pedidoService,
    ) {}

    public function index(Request $request): View
    {
        $trm = $this->trmService->obtenerActual();
        $departamentos = $this->geoService->departamentos();

        $filtrosProductos = [
            'buscar' => $request->query('buscar', ''),
            'precio_min' => $request->query('precio_min', ''),
            'precio_max' => $request->query('precio_max', ''),
            'solo_con_stock' => $request->boolean('solo_con_stock'),
            'orden' => $request->query('orden', 'nombre'),
            'mostrar_inactivos' => $request->boolean('mostrar_inactivos'),
        ];

        $queryFiltros = $filtrosProductos;
        if (! $filtrosProductos['mostrar_inactivos']) {
            $queryFiltros['activo'] = true;
        }

        $productos = Producto::query()
            ->filtrar($queryFiltros)
            ->get();

        $clientes = Cliente::query()->orderBy('nombre')->get();

        $filtrosPedidos = [
            'estado' => $request->query('estado_pedido', ''),
            'cliente_id' => $request->query('cliente_filtro', ''),
        ];

        $pedidos = Pedido::with(['cliente', 'detalles.producto'])
            ->filtrar($filtrosPedidos)
            ->latest()
            ->paginate(8)
            ->withQueryString();

        $kpis = [
            'productos_activos' => Producto::where('activo', true)->count(),
            'stock_bajo' => Producto::where('activo', true)
                ->where('stock', '<=', Producto::UMBRAL_STOCK_BAJO)
                ->count(),
            'clientes_total' => $clientes->count(),
            'pedidos_pendientes' => Pedido::where('estado', 'pendiente')->count(),
            'ventas_cop' => (float) Pedido::whereIn('estado', ['confirmado', 'despachado'])->sum('total_cop'),
        ];

        return view('catalogo.index', compact(
            'trm',
            'departamentos',
            'productos',
            'clientes',
            'pedidos',
            'filtrosProductos',
            'filtrosPedidos',
            'kpis',
        ));
    }

    public function guardarProducto(StoreProductoRequest $request): RedirectResponse
    {
        $datos = $request->validated();
        $datos['activo'] = $datos['activo'] ?? true;

        $producto = Producto::create($datos);

        return redirect()
            ->route('catalogo.index')
            ->with('exito', "Producto '{$producto->nombre}' ({$producto->sku}) agregado al catálogo.");
    }

    public function actualizarProducto(Request $request, Producto $producto): RedirectResponse
    {
        $datos = $request->validate([
            'precio_cop' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        $producto->update($datos);

        return redirect()
            ->route('catalogo.index')
            ->with('exito', "Inventario de '{$producto->nombre}' actualizado (Stock: {$producto->stock}, Precio: $" . number_format($producto->precio_cop, 0, ',', '.') . ').');
    }

    public function toggleActivoProducto(Producto $producto): RedirectResponse
    {
        $producto->update(['activo' => ! $producto->activo]);
        $estado = $producto->activo ? 'activado' : 'desactivado';

        return redirect()
            ->route('catalogo.index')
            ->with('exito', "Producto '{$producto->nombre}' {$estado} correctamente.");
    }

    public function registrarCliente(StoreClienteRequest $request): RedirectResponse
    {
        $cliente = Cliente::create($request->validated());

        return redirect()
            ->route('catalogo.index')
            ->with('exito', "Cliente '{$cliente->nombre}' registrado correctamente. Ya quedó seleccionado para tu pedido.")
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
            ->values()
            ->all();

        $vendedor = User::first() ?? User::factory()->create();

        try {
            $pedido = $this->pedidoService->crearPedido(
                clienteId: (int) $datos['cliente_id'],
                vendedorId: (int) $vendedor->id,
                items: $items,
            );
        } catch (ValidationException $e) {
            return redirect()
                ->route('catalogo.index')
                ->withInput()
                ->with('error_negocio', collect($e->errors())->flatten()->first());
        }

        return redirect()
            ->route('catalogo.index')
            ->with('exito', "¡Pedido #{$pedido->id} creado con éxito! Total: $" . number_format($pedido->total_cop, 0, ',', '.') . ' COP.');
    }

    public function cambiarEstadoPedido(CambiarEstadoPedidoRequest $request, Pedido $pedido): RedirectResponse
    {
        $nuevoEstado = (string) $request->validated('estado');

        try {
            $pedido = $this->pedidoService->cambiarEstado($pedido, $nuevoEstado);
        } catch (ValidationException $e) {
            return redirect()
                ->route('catalogo.index')
                ->with('error_negocio', collect($e->errors())->flatten()->first());
        }

        $extra = $nuevoEstado === 'cancelado' ? ' El stock de los productos fue devuelto automáticamente al inventario.' : '';

        return redirect()
            ->route('catalogo.index')
            ->with('exito', "Estado del pedido #{$pedido->id} actualizado a '{$pedido->estado}'.{$extra}");
    }
}
