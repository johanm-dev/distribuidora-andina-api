<?php

use App\Http\Controllers\Web\CatalogoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CatalogoController::class, 'index'])->name('catalogo.index');
Route::get('/catalogo', [CatalogoController::class, 'index']);
