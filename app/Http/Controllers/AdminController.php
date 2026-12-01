<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categoria;
use App\Models\Producto;
use App\Models\Inventario;
use App\Models\Pedido;

class AdminController extends Controller
{
    // verificar que el usuario sea admin
    private function esAdmin()
    {
        return session('usuario_id') && session('usuario_rol') === 'admin';
    }

    public function index()
    {
        if (!$this->esAdmin()) {
            return redirect('/login')->with('error', 'Acceso solo para administradores.');
        }

        $categorias = Categoria::all();
        $productos = Producto::with(['categoria', 'inventarios'])->orderByDesc('id_producto')->get();
        $pedidos = Pedido::with(['usuario', 'detalles.inventario.producto', 'pagos'])
            ->orderByDesc('id_pedido')
            ->get();

        $totalVentas = $pedidos->where('estado', '!=', 'cancelado')->sum('total');

        return view('admin.index', compact('categorias', 'productos', 'pedidos', 'totalVentas'));
    }

    public function crearProducto(Request $request)
    {
        if (!$this->esAdmin()) {
            return redirect('/login');
        }

        $request->validate([
            'nombre' => 'required|string|max:150',
            'id_categoria' => 'required|exists:categoria,id_categoria',
            'precio' => 'required|numeric|min:0',
            'descripcion' => 'nullable|string',
            'imagen' => 'nullable|string|max:255',
            'stock_inicial' => 'required|integer|min:0'
        ]);

        $producto = Producto::create([
            'nombre' => $request->nombre,
            'id_categoria' => $request->id_categoria,
            'precio' => $request->precio,
            'descripcion' => $request->descripcion,
            'imagen' => $request->imagen
        ]);

        // crear tallas iniciales para el producto nuevo
        foreach (['S', 'M', 'L', 'XL'] as $talla) {
            Inventario::create([
                'id_producto' => $producto->id_producto,
                'talla' => $talla,
                'stock' => $request->stock_inicial
            ]);
        }

        return back()->with('exito', 'Producto agregado con su inventario.');
    }

    public function eliminarProducto($id)
    {
        if (!$this->esAdmin()) {
            return redirect('/login');
        }

        Producto::where('id_producto', $id)->delete();
        return back()->with('exito', 'Producto eliminado.');
    }

    public function actualizarStock(Request $request, $id)
    {
        if (!$this->esAdmin()) {
            return redirect('/login');
        }

        $request->validate([
            'stock' => 'required|integer|min:0'
        ]);

        Inventario::where('id_inventario', $id)->update([
            'stock' => $request->stock
        ]);

        return back()->with('exito', 'Stock actualizado.');
    }

    public function actualizarEstadoPedido(Request $request, $id)
    {
        if (!$this->esAdmin()) {
            return redirect('/login');
        }

        $request->validate([
            'estado' => 'required|in:pendiente,enviado,entregado,cancelado'
        ]);

        Pedido::where('id_pedido', $id)->update([
            'estado' => $request->estado
        ]);

        return back()->with('exito', 'Estado del pedido actualizado.');
    }

    public function actualizarPrecio(Request $request, $id)
    {
        if (!$this->esAdmin()) {
            return redirect('/login');
        }

        $request->validate([
            'precio' => 'required|numeric|min:0'
        ]);

        Producto::where('id_producto', $id)->update([
            'precio' => $request->precio
        ]);

        return back()->with('exito', 'Precio actualizado.');
    }

    public function actualizarNombre(Request $request, $id)
    {
        if (!$this->esAdmin()) {
            return redirect('/login');
        }

        $request->validate([
            'nombre' => 'required|string|max:150'
        ]);

        Producto::where('id_producto', $id)->update([
            'nombre' => $request->nombre
        ]);

        return back()->with('exito', 'Nombre actualizado.');
    }
}