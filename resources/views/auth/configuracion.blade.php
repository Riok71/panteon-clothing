@extends('layout')

@section('contenido')
    <h1 class="text-2xl font-bold text-[#0B192C] mb-6">Configuración de Cuenta</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        {{-- Datos personales --}}
        <div class="bg-white p-6 rounded-xl border">
            <h2 class="text-lg font-bold text-[#0B192C] mb-4">Mis Datos Personales</h2>
            <form action="{{ url('/configuracion/datos') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium mb-1">Nombre completo</label>
                    <input type="text" name="nombre" value="{{ $usuario->nombre }}" required class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Correo electrónico</label>
                    <input type="email" name="correo" value="{{ $usuario->correo }}" required class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Dirección de envío</label>
                    <input type="text" name="direccion" value="{{ $usuario->direccion }}" placeholder="Ej: Calle 5 #10-20, Barrio Centro" class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>

                <button type="submit" class="bg-[#0B192C] text-[#D4AF37] px-5 py-2 rounded-lg font-bold hover:bg-slate-800 text-sm">
                    Guardar Cambios
                </button>
            </form>
        </div>

        {{-- Cambio de contraseña --}}
        <div class="bg-white p-6 rounded-xl border">
            <h2 class="text-lg font-bold text-[#0B192C] mb-4">Cambiar Contraseña</h2>
            <form action="{{ url('/configuracion/contrasena') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium mb-1">Contraseña actual</label>
                    <input type="password" name="contrasena_actual" required class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Nueva contraseña (mínimo 6 caracteres)</label>
                    <input type="password" name="nueva_contrasena" required minlength="6" class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Confirmar nueva contraseña</label>
                    <input type="password" name="nueva_contrasena_confirmation" required minlength="6" class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>

                <button type="submit" class="bg-[#D4AF37] text-[#0B192C] px-5 py-2 rounded-lg font-bold hover:bg-yellow-500 text-sm">
                    Actualizar Contraseña
                </button>
            </form>
        </div>
    </div>

    {{-- Historial de pedidos --}}
    <div class="bg-white rounded-xl border overflow-x-auto">
        <div class="p-4 border-b bg-[#0B192C] text-white font-bold">
            Mis Pedidos
        </div>
        @if($pedidos->isEmpty())
            <p class="p-6 text-gray-500 text-sm">Aún no has realizado ningún pedido.</p>
        @else
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="p-4">Pedido</th>
                        <th class="p-4">Prendas</th>
                        <th class="p-4">Total / Pago</th>
                        <th class="p-4">Estado</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($pedidos as $ped)
                        <tr>
                            <td class="p-4 font-bold">#{{ $ped->id_pedido }}</td>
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
                                <span class="px-2.5 py-1 rounded text-xs font-bold
                                    @if($ped->estado === 'entregado') bg-green-100 text-green-800
                                    @elseif($ped->estado === 'cancelado') bg-red-100 text-red-800
                                    @elseif($ped->estado === 'enviado') bg-blue-100 text-blue-800
                                    @else bg-yellow-100 text-yellow-800 @endif">
                                    {{ ucfirst($ped->estado) }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection