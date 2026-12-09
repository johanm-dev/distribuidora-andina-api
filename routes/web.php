<?php

use App\Http\Controllers\Web\CatalogoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CatalogoController::class, 'index'])->name('catalogo.index');
Route::get('/catalogo', [CatalogoController::class, 'index']);

Route::post('/catalogo/productos', [CatalogoController::class, 'guardarProducto'])->name('catalogo.productos.store');
Route::patch('/catalogo/productos/{producto}', [CatalogoController::class, 'actualizarProducto'])->name('catalogo.productos.update');
Route::patch('/catalogo/productos/{producto}/toggle', [CatalogoController::class, 'toggleActivoProducto'])->name('catalogo.productos.toggle');

Route::post('/catalogo/clientes', [CatalogoController::class, 'registrarCliente'])->name('catalogo.clientes.store');

Route::post('/catalogo/pedidos', [CatalogoController::class, 'crearPedido'])->name('catalogo.pedidos.store');
Route::patch('/catalogo/pedidos/{pedido}/estado', [CatalogoController::class, 'cambiarEstadoPedido'])->name('catalogo.pedidos.estado');
