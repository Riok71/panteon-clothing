<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categoria;
use App\Models\Producto;

class TiendaController extends Controller
{
    public function index(Request $request)
    {
        $categorias = Categoria::all();
        $categoriaActiva = $request->query('categoria');

        $consulta = Producto::with(['categoria', 'inventarios']);

        // filtrar si eligio una categoria
        if ($categoriaActiva) {
            $consulta->where('id_categoria', $categoriaActiva);
        }

        $productos = $consulta->get();

        return view('tienda.index', compact('categorias', 'productos', 'categoriaActiva'));
    }
}