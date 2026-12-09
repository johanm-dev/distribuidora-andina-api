<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductoRequest;
use App\Http\Requests\UpdateProductoRequest;
use App\Http\Resources\ProductoResource;
use App\Models\Producto;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class ProductoController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $productos = Producto::query()
            ->filtrar($request->query())
            ->paginate(10);

        return ProductoResource::collection($productos);
    }

    public function store(StoreProductoRequest $request): JsonResponse
    {
        $producto = Producto::create($request->validated());

        return (new ProductoResource($producto))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Producto $producto): ProductoResource
    {
        return new ProductoResource($producto);
    }

    public function update(UpdateProductoRequest $request, Producto $producto): ProductoResource
    {
        $producto->update($request->validated());

        return new ProductoResource($producto);
    }

    public function destroy(Producto $producto): Response|JsonResponse
    {
        if ($producto->detalles()->exists()) {
            return response()->json([
                'mensaje' => 'No se puede eliminar un producto que ya tiene pedidos registrados. Desactívalo enviando activo=false.',
            ], 422);
        }

        $producto->delete();

        return response()->noContent();
    }
}
