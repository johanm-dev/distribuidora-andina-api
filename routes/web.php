<?php

use App\Http\Controllers\Web\CatalogoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CatalogoController::class, 'index'])->name('catalogo.index');
Route::get('/catalogo', [CatalogoController::class, 'index']);
Route::post('/catalogo/clientes', [CatalogoController::class, 'registrarCliente'])->name('catalogo.clientes.store');
Route::post('/catalogo/pedidos', [CatalogoController::class, 'crearPedido'])->name('catalogo.pedidos.store');
Route::patch('/catalogo/pedidos/{pedido}/estado', [CatalogoController::class, 'cambiarEstadoPedido'])->name('catalogo.pedidos.estado');
