@extends('layout')

@section('contenido')
    <div class="max-w-md mx-auto bg-white p-8 rounded-xl shadow-sm border border-gray-200 mt-6">
        <h2 class="text-2xl font-bold text-[#0B192C] mb-6 text-center">Crear Cuenta</h2>

        <form action="{{ url('/registro') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1">Nombre completo</label>
                <input type="text" name="nombre" required class="w-full border rounded-lg px-3 py-2">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Correo electrónico</label>
                <input type="email" name="correo" required class="w-full border rounded-lg px-3 py-2">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Dirección de envío</label>
                <input type="text" name="direccion" class="w-full border rounded-lg px-3 py-2">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Contraseña (mínimo 6 caracteres)</label>
                <input type="password" name="contrasena" required minlength="6" class="w-full border rounded-lg px-3 py-2">
            </div>

            <button type="submit" class="w-full bg-[#D4AF37] text-[#0B192C] py-2.5 rounded-lg font-bold hover:bg-yellow-500">
                Registrarme
            </button>
        </form>
    </div>
@endsection