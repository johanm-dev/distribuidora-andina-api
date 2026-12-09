<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ClienteController;
use App\Http\Controllers\Api\GeoController;
use App\Http\Controllers\Api\PedidoController;
use App\Http\Controllers\Api\ProductoController;
use Illuminate\Support\Facades\Route;

// Rutas públicas
Route::get('/estado', function () {
    return response()->json([
        'ok' => true,
        'fecha' => now()->toIso8601String(),
    ]);
});

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:20,1');

Route::prefix('geo')->middleware('throttle:60,1')->group(function () {
    Route::get('/departamentos', [GeoController::class, 'departamentos']);
    Route::get('/departamentos/{departmentId}/ciudades', [GeoController::class, 'ciudades'])
        ->whereNumber('departmentId');
});

// Rutas versionadas y protegidas con Sanctum + límite de peticiones
Route::prefix('v1')->middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::apiResource('productos', ProductoController::class);
    Route::apiResource('clientes', ClienteController::class)->only(['index', 'store', 'show']);
    Route::apiResource('pedidos', PedidoController::class)->only(['index', 'store']);
    Route::patch('/pedidos/{pedido}/estado', [PedidoController::class, 'cambiarEstado']);
});
