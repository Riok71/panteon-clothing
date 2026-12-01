@extends('layout')

@section('contenido')
    {{-- Encabezado principal --}}
    <div class="bg-[#0B192C] text-white rounded-xl p-8 mb-8 flex flex-col md:flex-row justify-between items-center gap-4">
        <div>
            <h1 class="text-3xl font-bold text-[#D4AF37] mb-2">Nueva Colección Panteon</h1>
            <p class="text-gray-300">Ropa urbana con estilo clásico. Elige tu talla y compra en línea.</p>
        </div>
        <a href="{{ url('/carrito') }}" class="bg-[#D4AF37] text-[#0B192C] px-5 py-2.5 rounded-lg font-bold hover:bg-yellow-500">
            Ver Carrito
        </a>
    </div>

    {{-- Filtro por categorías --}}
    <div class="flex flex-wrap gap-2 mb-6">
        <a href="{{ url('/') }}"
           class="px-4 py-1.5 rounded-full text-sm font-medium border {{ !$categoriaActiva ? 'bg-[#0B192C] text-[#D4AF37] border-[#0B192C]' : 'bg-white text-gray-700 hover:bg-gray-100' }}">
            Todas
        </a>
        @foreach($categorias as $cat)
            <a href="{{ url('/?categoria=' . $cat->id_categoria) }}"
               class="px-4 py-1.5 rounded-full text-sm font-medium border {{ $categoriaActiva == $cat->id_categoria ? 'bg-[#0B192C] text-[#D4AF37] border-[#0B192C]' : 'bg-white text-gray-700 hover:bg-gray-100' }}">
                {{ $cat->nombre }}
            </a>
        @endforeach
    </div>

    {{-- Catálogo de prendas --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($productos as $prod)
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden flex flex-col">
                {{-- Imagen con zoom al pasar el cursor y vista completa al hacer clic --}}
                <div class="overflow-hidden h-60 bg-gray-100">
                    <img src="{{ $prod->imagen ?: 'https://via.placeholder.com/400x300?text=Panteon' }}"
                         alt="{{ $prod->nombre }}"
                         onclick="abrirVistaPrevia(this)"
                         title="Haz clic para ver la prenda completa"
                         class="w-full h-full object-cover cursor-zoom-in transition-transform duration-300 ease-in-out hover:scale-110">
                </div>

                <div class="p-5 flex flex-col flex-grow">
                    <span class="text-xs uppercase tracking-wider text-[#D4AF37] font-bold">
                        {{ $prod->categoria->nombre }}
                    </span>
                    <h2 class="text-lg font-bold text-[#0B192C] mt-1">{{ $prod->nombre }}</h2>
                    <p class="text-sm text-gray-600 mt-1 flex-grow">{{ $prod->descripcion }}</p>

                    <p class="text-xl font-bold text-[#0B192C] mt-4">
                        ${{ number_format($prod->precio, 0, ',', '.') }}
                    </p>

                    {{-- Formulario para elegir talla y agregar al carrito --}}
                    <form action="{{ url('/carrito/agregar') }}" method="POST" class="mt-4 space-y-3">
                        @csrf
                        <div class="flex gap-2">
                            <select name="id_inventario" required class="w-full border rounded-lg px-3 py-2 text-sm bg-gray-50">
                                <option value="">Elige talla</option>
                                @foreach($prod->inventarios as $inv)
                                    @if($inv->stock > 0)
                                        <option value="{{ $inv->id_inventario }}">
                                            Talla {{ $inv->talla }} ({{ $inv->stock }} disp.)
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                            <input type="number" name="cantidad" value="1" min="1" max="10"
                                   class="w-20 border rounded-lg px-2 py-2 text-sm text-center">
                        </div>

                        <button type="submit"
                                class="w-full bg-[#0B192C] text-white py-2 rounded-lg font-semibold hover:bg-slate-800 transition">
                            Agregar al carrito
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-gray-500 col-span-3 text-center py-10">No hay productos en esta categoría.</p>
        @endforelse
    </div>

    {{-- Modal de vista previa completa --}}
    <div id="vista-previa" onclick="cerrarVistaPrevia()" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 p-4">
        <div onclick="event.stopPropagation()" class="relative bg-white p-4 rounded-xl shadow-2xl border border-gray-200 max-w-lg w-full text-center">
            <button type="button" onclick="cerrarVistaPrevia()"
                    class="absolute top-2 right-3 text-gray-400 hover:text-[#0B192C] text-2xl font-bold leading-none">
                &times;
            </button>
            <img id="vista-previa-img" src="" alt="" class="max-h-[75vh] w-full object-contain rounded-lg mx-auto">
            <p id="vista-previa-titulo" class="text-sm font-bold text-[#0B192C] mt-3"></p>
        </div>
    </div>

    <script>
        const vistaPrevia = document.getElementById('vista-previa');
        const vistaPreviaImg = document.getElementById('vista-previa-img');
        const vistaPreviaTitulo = document.getElementById('vista-previa-titulo');

        // Abre la imagen completa al hacer clic
        function abrirVistaPrevia(img) {
            vistaPreviaImg.src = img.src;
            vistaPreviaTitulo.textContent = img.alt;
            vistaPrevia.classList.remove('hidden');
            vistaPrevia.classList.add('flex');
        }

        // Cierra el modal
        function cerrarVistaPrevia() {
            vistaPrevia.classList.add('hidden');
            vistaPrevia.classList.remove('flex');
        }

        // Permite cerrar también con la tecla Escape
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') cerrarVistaPrevia();
        });
    </script>
@endsection