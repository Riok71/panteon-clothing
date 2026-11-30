@extends('layout')

@section('contenido')
    <div class="max-w-md mx-auto bg-white p-8 rounded-xl shadow-sm border border-gray-200 mt-6">
        <h2 class="text-2xl font-bold text-[#0B192C] mb-6 text-center">Iniciar Sesión</h2>

        <form action="{{ url('/login') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1">Correo electrónico</label>
                <input type="email" name="correo" required class="w-full border rounded-lg px-3 py-2">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Contraseña</label>
                <input type="password" name="contrasena" required class="w-full border rounded-lg px-3 py-2">
            </div>

            <button type="submit" class="w-full bg-[#0B192C] text-[#D4AF37] py-2.5 rounded-lg font-bold hover:bg-slate-800">
                Entrar
            </button>
        </form>

        <p class="text-sm text-center text-gray-600 mt-4">
            ¿No tienes cuenta? <a href="{{ url('/registro') }}" class="text-[#0B192C] font-semibold underline">Regístrate aquí</a>
        </p>
    </div>
@endsection