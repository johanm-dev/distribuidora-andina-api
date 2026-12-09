<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CambiarEstadoPedidoRequest;
use App\Http\Requests\StorePedidoRequest;
use App\Http\Resources\PedidoResource;
use App\Models\Pedido;
use App\Services\PedidoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PedidoController extends Controller
{
    public function __construct(private readonly PedidoService $pedidoService) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $pedidos = Pedido::with(['cliente', 'detalles.producto'])
            ->where('user_id', $request->user()->id)
            ->filtrar($request->query())
            ->latest()
            ->paginate(10);

        return PedidoResource::collection($pedidos);
    }

    public function store(StorePedidoRequest $request): JsonResponse
    {
        $datos = $request->validated();

        $pedido = $this->pedidoService->crearPedido(
            clienteId: (int) $datos['cliente_id'],
            vendedorId: (int) $request->user()->id,
            items: $datos['items'],
        );

        return (new PedidoResource($pedido))
            ->response()
            ->setStatusCode(201);
    }

    public function cambiarEstado(CambiarEstadoPedidoRequest $request, Pedido $pedido): PedidoResource|JsonResponse
    {
        if ($pedido->user_id !== $request->user()->id) {
            return response()->json([
                'mensaje' => 'No tienes permiso para modificar un pedido de otro vendedor.',
            ], 403);
        }

        $pedido = $this->pedidoService->cambiarEstado(
            $pedido,
            (string) $request->validated('estado'),
        );

        return new PedidoResource($pedido);
    }
}
