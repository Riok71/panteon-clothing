@extends('layout')

@section('contenido')
    <h1 class="text-2xl font-bold text-[#0B192C] mb-6">Panel de Administración</h1>

    <!-- resumen rapido -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <div class="bg-white p-5 rounded-xl border">
            <p class="text-xs uppercase text-gray-500 font-semibold">Productos registrados</p>
            <p class="text-2xl font-bold text-[#0B192C] mt-1">{{ $productos->count() }}</p>
        </div>
        <div class="bg-white p-5 rounded-xl border">
            <p class="text-xs uppercase text-gray-500 font-semibold">Total pedidos</p>
            <p class="text-2xl font-bold text-[#0B192C] mt-1">{{ $pedidos->count() }}</p>
        </div>
        <div class="bg-white p-5 rounded-xl border">
            <p class="text-xs uppercase text-gray-500 font-semibold">Ingresos por ventas</p>
            <p class="text-2xl font-bold text-[#D4AF37] mt-1">${{ number_format($totalVentas, 0, ',', '.') }}</p>
        </div>
    </div>

    <!-- formulario para crear producto -->
    <div class="bg-white p-6 rounded-xl border mb-8">
        <h2 class="text-lg font-bold text-[#0B192C] mb-4">Agregar Nueva Prenda</h2>
        <form action="{{ url('/admin/productos') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1">Nombre de la prenda</label>
                <input type="text" name="nombre" required class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Categoría</label>
                <select name="id_categoria" required class="w-full border rounded-lg px-3 py-2 text-sm">
                    @foreach($categorias as $cat)
                        <option value="{{ $cat->id_categoria }}">{{ $cat->nombre }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Precio (COP)</label>
                <input type="number" name="precio" required min="0" class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Stock inicial por cada talla (S, M, L, XL)</label>
                <input type="number" name="stock_inicial" value="5" required min="0" class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1">URL de imagen (opcional)</label>
                <input type="text" name="imagen" placeholder="https://..." class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1">Descripción</label>
                <textarea name="descripcion" rows="2" class="w-full border rounded-lg px-3 py-2 text-sm"></textarea>
            </div>

            <div class="md:col-span-2">
                <button type="submit" class="bg-[#0B192C] text-[#D4AF37] px-6 py-2 rounded-lg font-bold hover:bg-slate-800">
                    Guardar Prenda
                </button>
            </div>
        </form>
    </div>

    <!-- control de inventario por talla -->
    <div class="bg-white rounded-xl border overflow-x-auto mb-8">
        <div class="p-4 border-b bg-[#0B192C] text-white font-bold">
            Inventario de Productos por Talla
        </div>
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="p-4">Prenda</th>
                    <th class="p-4">Precio</th>
                    <th class="p-4">Stock por talla</th>
                    <th class="p-4">Acción</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach($productos as $prod)
                    <tr>
                        <td class="p-4">
                            <form action="{{ url('/admin/productos/' . $prod->id_producto . '/nombre') }}" method="POST" class="flex items-center gap-1">
                                @csrf
                                <input type="text" name="nombre" value="{{ $prod->nombre }}" required class="w-48 text-xs font-bold text-[#0B192C] border rounded px-2 py-1">
                                <button type="submit" class="text-xs bg-[#0B192C] text-white px-2 py-1 rounded hover:bg-slate-700">
                                    OK
                                </button>
                            </form>
                            <p class="text-xs text-gray-500 mt-1">{{ $prod->categoria->nombre }}</p>
                        </td>
                        <td class="p-4">
                            <form action="{{ url('/admin/productos/' . $prod->id_producto . '/precio') }}" method="POST" class="flex items-center gap-1">
                                @csrf
                                <span class="text-xs font-bold">$</span>
                                <input type="number" name="precio" value="{{ (int)$prod->precio }}" min="0" class="w-24 text-xs border rounded px-2 py-1">
                                <button type="submit" class="text-xs bg-[#0B192C] text-white px-2 py-1 rounded hover:bg-slate-700">
                                    OK
                                </button>
                            </form>
                        </td>
                        <td class="p-4">
                            <div class="flex flex-wrap gap-2">
                                @foreach($prod->inventarios as $inv)
                                    <form action="{{ url('/admin/inventario/' . $inv->id_inventario) }}" method="POST" class="flex items-center gap-1 bg-gray-50 border rounded px-2 py-1">
                                        @csrf
                                        <span class="text-xs font-bold">{{ $inv->talla }}:</span>
                                        <input type="number" name="stock" value="{{ $inv->stock }}" min="0" class="w-12 text-xs border rounded px-1 py-0.5 text-center">
                                        <button type="submit" class="text-xs bg-[#0B192C] text-white px-2 py-0.5 rounded hover:bg-slate-700">
                                            OK
                                        </button>
                                    </form>
                                @endforeach
                            </div>
                        </td>
                        <td class="p-4">
                            <form action="{{ url('/admin/productos/' . $prod->id_producto) }}" method="POST" onsubmit="return confirm('¿Eliminar esta prenda?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline font-medium">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- gestion de pedidos -->
    <div class="bg-white rounded-xl border overflow-x-auto">
        <div class="p-4 border-b bg-[#0B192C] text-white font-bold">
            Pedidos de Clientes
        </div>
        @if($pedidos->isEmpty())
            <p class="p-6 text-gray-500 text-sm">Todavía no hay pedidos registrados.</p>
        @else
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="p-4">Pedido</th>
                        <th class="p-4">Cliente</th>
                        <th class="p-4">Prendas</th>
                        <th class="p-4">Total / Pago</th>
                        <th class="p-4">Estado</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($pedidos as $ped)
                        <tr>
                            <td class="p-4 font-bold">#{{ $ped->id_pedido }}</td>
                            <td class="p-4">
                                <p class="font-medium">{{ $ped->usuario->nombre }}</p>
                                <p class="text-xs text-gray-500">{{ $ped->usuario->direccion }}</p>
                            </td>
                            <td class="p-4 text-xs">
                                @foreach($ped->detalles as $det)
                                    <div>{{ $det->cantidad }}x {{ $det->inventario->producto->nombre }} ({{ $det->inventario->talla }})</div>
                                @endforeach
                            </td>
                            <td class="p-4">
                                <p class="font-bold">${{ number_format($ped->total, 0, ',', '.') }}</p>
                                <p class="text-xs text-gray-500">{{ $ped->pagos->first()->metodo ?? 'N/A' }}</p>
                            </td>
                            <td class="p-4">
                                <form action="{{ url('/admin/pedidos/' . $ped->id_pedido) }}" method="POST" class="flex items-center gap-2">
                                    @csrf
                                    <select name="estado" class="border rounded px-2 py-1 text-xs">
                                        @foreach(['pendiente', 'enviado', 'entregado', 'cancelado'] as $est)
                                            <option value="{{ $est }}" {{ $ped->estado === $est ? 'selected' : '' }}>
                                                {{ ucfirst($est) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="bg-[#D4AF37] text-[#0B192C] px-2.5 py-1 rounded text-xs font-bold hover:bg-yellow-500">
                                        Guardar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection