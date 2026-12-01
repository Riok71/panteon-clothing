<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panteon Clothing</title>
    <link rel="icon" href="{{ asset('logo.png') }}" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen flex flex-col">

    {{-- Barra de navegación fija --}}
    <nav class="sticky top-0 z-50 bg-[#0B192C] text-white shadow-md">
        <div class="max-w-6xl mx-auto px-4 py-2.5 flex flex-wrap justify-between items-center gap-4">
            <a href="{{ url('/') }}" class="bg-white h-12 px-2 rounded-lg flex items-center justify-center overflow-hidden shadow-sm hover:opacity-95 transition">
                <img src="{{ asset('logo.png') }}" alt="Panteon Clothing" class="h-24 w-auto max-w-none object-contain">
            </a>

            <div class="flex items-center gap-5 text-sm font-medium">
                <a href="{{ url('/') }}" class="hover:text-[#D4AF37]">Catálogo</a>

                @if(session('usuario_id'))
                    <a href="{{ url('/carrito') }}" class="hover:text-[#D4AF37]">Mi Carrito</a>
                    <a href="{{ url('/configuracion') }}" class="hover:text-[#D4AF37]">Configuración</a>

                    @if(session('usuario_rol') === 'admin')
                        <a href="{{ url('/admin') }}" class="bg-[#D4AF37] text-[#0B192C] px-3 py-1 rounded font-semibold hover:bg-yellow-500">
                            Panel Admin
                        </a>
                    @endif

                    <span class="text-gray-300 hidden sm:inline">{{ session('usuario_nombre') }}</span>

                    <form action="{{ url('/logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-red-400 hover:text-red-300 font-medium">Salir</button>
                    </form>
                @else
                    <a href="{{ url('/login') }}" class="hover:text-[#D4AF37]">Ingresar</a>
                    <a href="{{ url('/registro') }}" class="bg-[#D4AF37] text-[#0B192C] px-3 py-1.5 rounded font-semibold hover:bg-yellow-500">
                        Registrarse
                    </a>
                @endif
            </div>
        </div>
    </nav>

    {{-- Contenido principal y alertas --}}
    <main class="max-w-6xl w-full mx-auto px-4 py-8 flex-1">
        @if(session('exito'))
            <div class="mb-6 bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded-lg text-sm">
                {{ session('exito') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded-lg text-sm">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded-lg text-sm">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('contenido')
    </main>

    {{-- Pie de página --}}
    <footer class="bg-[#0B192C] text-gray-400 text-center py-6 text-sm mt-auto">
        <p>&copy; {{ date('Y') }} <span class="text-[#D4AF37] font-semibold">Panteon Clothing</span>. Todos los derechos reservados.</p>
    </footer>

</body>
</html>