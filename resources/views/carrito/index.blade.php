@extends('layout')

@section('contenido')
    <h1 class="text-2xl font-bold text-[#0B192C] mb-6">Mi Carrito de Compras</h1>

    @if($carrito->detalles->isEmpty())
        <div class="bg-white p-8 rounded-xl border text-center">
            <p class="text-gray-600 mb-4">Tu carrito está vacío.</p>
            <a href="{{ url('/') }}" class="bg-[#0B192C] text-[#D4AF37] px-5 py-2 rounded-lg font-semibold">
                Ir al catálogo
            </a>
        </div>
    @else
        <div class="bg-white rounded-xl border overflow-x-auto mb-6">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#0B192C] text-white">
                    <tr>
                        <th class="p-4">Prenda</th>
                        <th class="p-4">Talla</th>
                        <th class="p-4">Precio</th>
                        <th class="p-4">Cantidad</th>
                        <th class="p-4">Subtotal</th>
                        <th class="p-4">Acción</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($carrito->detalles as $item)
                        <tr>
                            <td class="p-4 font-medium">{{ $item->inventario->producto->nombre }}</td>
                            <td class="p-4">{{ $item->inventario->talla }}</td>
                            <td class="p-4">${{ number_format($item->inventario->producto->precio, 0, ',', '.') }}</td>
                            <td class="p-4">{{ $item->cantidad }}</td>
                            <td class="p-4 font-semibold">
                                ${{ number_format($item->inventario->producto->precio * $item->cantidad, 0, ',', '.') }}
                            </td>
                            <td class="p-4">
                                <form action="{{ url('/carrito/eliminar/' . $item->id_detalle_carrito) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Quitar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- confirmar pago -->
        <div class="bg-white p-6 rounded-xl border flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="text-xl font-bold text-[#0B192C]">
                Total a pagar: <span class="text-[#D4AF37]">${{ number_format($total, 0, ',', '.') }}</span>
            </div>

            <form action="{{ url('/carrito/comprar') }}" method="POST" class="flex flex-wrap items-center gap-3">
                @csrf
                <select name="metodo" required class="border rounded-lg px-3 py-2 text-sm">
                    <option value="Tarjeta">Tarjeta de Crédito / Débito</option>
                    <option value="Nequi">Nequi</option>
                    <option value="PSE">PSE</option>
                    <option value="Contraentrega">Pago contraentrega</option>
                </select>
                <button type="submit" class="bg-[#D4AF37] text-[#0B192C] px-6 py-2 rounded-lg font-bold hover:bg-yellow-500">
                    Confirmar Compra
                </button>
            </form>
        </div>
    @endif

    <!-- historial de pedidos del cliente -->
    @if($pedidos->isNotEmpty())
        <h2 class="text-xl font-bold text-[#0B192C] mt-10 mb-4">Mis Pedidos Recientes</h2>
        <div class="space-y-4">
            @foreach($pedidos as $pedido)
                <div class="bg-white p-5 rounded-xl border">
                    <div class="flex justify-between items-center border-b pb-2 mb-3">
                        <span class="font-bold text-[#0B192C]">Pedido #{{ $pedido->id_pedido }}</span>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800 uppercase">
                            {{ $pedido->estado }}
                        </span>
                    </div>
                    <ul class="text-sm text-gray-700 space-y-1 mb-3">
                        @foreach($pedido->detalles as $det)
                            <li>
                                {{ $det->cantidad }}x {{ $det->inventario->producto->nombre }} (Talla {{ $det->inventario->talla }})
                                - ${{ number_format($det->precio_unitario, 0, ',', '.') }}
                            </li>
                        @endforeach
                    </ul>
                    <div class="text-sm flex justify-between text-gray-600">
                        <span>Método: {{ $pedido->pagos->first()->metodo ?? 'N/A' }}</span>
                        <span class="font-bold text-[#0B192C]">Total: ${{ number_format($pedido->total, 0, ',', '.') }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection