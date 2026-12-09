<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use App\Services\TrmService;
use Illuminate\View\View;

class CatalogoController extends Controller
{
    public function index(TrmService $trmService): View
    {
        $trm = $trmService->obtenerActual();
        $productos = Producto::where('activo', true)->orderBy('nombre')->get();

        return view('catalogo.index', compact('trm', 'productos'));
    }
}
