@props(['evento'])
{{--
    Componente: Tarjeta de Evento Realizado
    Descripción: Muestra una tarjeta interactiva con la imagen principal del evento realizado, título, fecha y un indicador de galería si hay imágenes disponibles. Al hacer clic, se puede mostrar más información en un modal.
--}}
@php
    $primeraImagen = $evento->imagenes->first();
    $imagenUrl = $primeraImagen ? asset('storage/' . $primeraImagen->imagen_url) : 'https://placehold.co/600x400/333/FFF?text=Evento+Realizado';
@endphp
<button type="button" 
    class="event-card-realizado group relative rounded-xl overflow-hidden shadow-2xl block h-[450px] text-left transform hover:-translate-y-2 transition-all duration-500 border border-gray-800" 
    data-bg-image="{{ $primeraImagen ? asset('storage/' . $primeraImagen->imagen_url) : '' }}"
    data-titulo="{{ $evento->titulo }}"
    data-fecha="{{ $evento->fecha_evento->translatedFormat('d \d\e F, Y') }}"
    data-descripcion="{{ $evento->descripcion }}"
    data-imagenes="{{ json_encode($evento->imagenes->pluck('imagen_url')) }}">
    
    <img class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700 ease-in-out" src="{{ $imagenUrl }}" alt="Foto de {{ $evento->titulo }}">
    <div class="absolute inset-0 bg-gradient-to-t from-black via-black/80 to-transparent opacity-80 group-hover:opacity-95 transition-opacity duration-300"></div>

    @if($evento->imagenes->count() > 0)
    <div class="absolute top-4 right-4 z-10">
        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-yellow-500 text-black shadow-lg tracking-wider uppercase">
            <i class="fas fa-images mr-2"></i>
            Galería
        </span>
    </div>
    @endif

    <div class="absolute inset-0 flex flex-col justify-end p-8 text-white">
        <p class="text-md font-bold text-gray-400 flex items-center mb-2">
            <i class="far fa-calendar-check mr-2"></i>
            {{ $evento->fecha_evento->translatedFormat('d \d\e F, Y') }}
        </p>
        <div class="transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
            <h3 class="text-2xl font-bold text-white drop-shadow-lg mb-2 font-display">
                {{ $evento->titulo }}
            </h3>
            <div class="mt-4 inline-flex items-center text-yellow-400 font-bold tracking-wide uppercase text-sm opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-100">
                Ver Galería
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2 transform group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                </svg>
            </div>
        </div>
    </div>
</button>