<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Carrito;
use App\Models\DetalleCarrito;
use App\Models\Inventario;
use App\Models\Pedido;
use App\Models\DetallePedido;
use App\Models\Pago;

class CarritoController extends Controller
{
    public function index()
    {
        if (!session('usuario_id')) {
            return redirect('/login')->with('error', 'Inicia sesión para ver tu carrito.');
        }

        $carrito = Carrito::with('detalles.inventario.producto')
            ->firstOrCreate(['id_usuario' => session('usuario_id')]);

        $total = 0;
        foreach ($carrito->detalles as $item) {
            $total += $item->inventario->producto->precio * $item->cantidad;
        }

        // historial de pedidos del cliente
        $pedidos = Pedido::with(['detalles.inventario.producto', 'pagos'])
            ->where('id_usuario', session('usuario_id'))
            ->orderByDesc('id_pedido')
            ->get();

        return view('carrito.index', compact('carrito', 'total', 'pedidos'));
    }

    public function agregar(Request $request)
    {
        if (!session('usuario_id')) {
            return redirect('/login')->with('error', 'Debes iniciar sesión para agregar prendas.');
        }

        $request->validate([
            'id_inventario' => 'required|exists:inventario,id_inventario',
            'cantidad' => 'required|integer|min:1'
        ]);

        $inventario = Inventario::findOrFail($request->id_inventario);

        if ($inventario->stock < $request->cantidad) {
            return back()->with('error', 'No hay suficiente stock en esa talla.');
        }

        $carrito = Carrito::firstOrCreate(['id_usuario' => session('usuario_id')]);

        $detalle = DetalleCarrito::where('id_carrito', $carrito->id_carrito)
            ->where('id_inventario', $inventario->id_inventario)
            ->first();

        if ($detalle) {
            $nuevaCantidad = $detalle->cantidad + $request->cantidad;
            if ($nuevaCantidad > $inventario->stock) {
                return back()->with('error', 'Superaste el stock disponible para esta talla.');
            }
            $detalle->update(['cantidad' => $nuevaCantidad]);
        } else {
            DetalleCarrito::create([
                'id_carrito' => $carrito->id_carrito,
                'id_inventario' => $inventario->id_inventario,
                'cantidad' => $request->cantidad
            ]);
        }

        return redirect('/carrito')->with('exito', 'Prenda agregada al carrito.');
    }

    public function eliminar($id)
    {
        DetalleCarrito::where('id_detalle_carrito', $id)->delete();
        return back()->with('exito', 'Producto eliminado del carrito.');
    }

    public function comprar(Request $request)
    {
        if (!session('usuario_id')) {
            return redirect('/login');
        }

        $request->validate([
            'metodo' => 'required|string|max:50'
        ]);

        $carrito = Carrito::with('detalles.inventario.producto')
            ->where('id_usuario', session('usuario_id'))
            ->first();

        if (!$carrito || $carrito->detalles->isEmpty()) {
            return back()->with('error', 'Tu carrito está vacío.');
        }

        // transaccion para guardar pedido, pago y bajar stock al mismo tiempo
        DB::transaction(function () use ($carrito, $request) {
            $total = 0;
            foreach ($carrito->detalles as $item) {
                $total += $item->inventario->producto->precio * $item->cantidad;
            }

            $pedido = Pedido::create([
                'id_usuario' => session('usuario_id'),
                'estado' => 'pendiente',
                'total' => $total
            ]);

            foreach ($carrito->detalles as $item) {
                DetallePedido::create([
                    'id_pedido' => $pedido->id_pedido,
                    'id_inventario' => $item->id_inventario,
                    'cantidad' => $item->cantidad,
                    'precio_unitario' => $item->inventario->producto->precio
                ]);

                // descontar del inventario
                $item->inventario->decrement('stock', $item->cantidad);
            }

            Pago::create([
                'id_pedido' => $pedido->id_pedido,
                'metodo' => $request->metodo,
                'monto' => $total,
                'estado' => 'pagado'
            ]);

            // vaciar el carrito
            $carrito->detalles()->delete();
        });

        return redirect('/carrito')->with('exito', '¡Compra realizada con éxito! Tu pedido fue registrado.');
    }
}