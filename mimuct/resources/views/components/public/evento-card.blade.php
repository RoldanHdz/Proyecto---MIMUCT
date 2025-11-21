@props(['evento'])

{{--
    Componente: Tarjeta de Evento (Pendiente)
    Descripción: Muestra una tarjeta detallada con la imagen del flyer, título, fecha y descripción del evento.
--}}
<div class="event-card group relative rounded-xl overflow-hidden shadow-2xl block h-[450px] border border-gray-800" data-bg-image="{{ $evento->flyer_url ? asset('storage/'. $evento->flyer_url) : '' }}">
                            
    {{-- Restaurada la animación de zoom en la imagen --}}
    <img class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700 ease-in-out" src="{{ $evento->flyer_url ? asset('storage/' . $evento->flyer_url) : 'https://placehold.co/600x400/333/FFF?text=Evento' }}" alt="Flyer de {{ $evento->titulo }}">
    
    {{-- Restaurada la animación de opacidad en el gradiente --}}
    <div class="absolute inset-0 bg-gradient-to-t from-black via-black/80 to-transparent opacity-80 group-hover:opacity-95 transition-opacity duration-300"></div>
    
    <div class="absolute inset-0 flex flex-col justify-end p-8 text-white">
        
        {{-- Fecha --}}
        <p class="text-md font-bold text-yellow-400 flex items-center mb-2 drop-shadow-md">
            <i class="far fa-calendar-alt mr-2"></i>
            {{ $evento->fecha_evento->translatedFormat('d \d\e F, Y') }}
        </p>
        
        {{-- Contenedor de Texto (Restaurada la animación de slide) --}}
        <div class="transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
            <h3 class="text-2xl font-bold text-white drop-shadow-lg mb-2 font-display">
                {{ $evento->titulo }}
            </h3>
            
            {{-- Descripción (Restaurada la animación de fade-in) --}}
            <p class="text-gray-300 text-sm flex items-start opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-100">
                <i class="fas fa-info-circle mr-2 mt-1 flex-shrink-0 text-indigo-400"></i>
                <span class="flex-1 break-words">{{ Str::limit($evento->descripcion, 100) }}</span>
            </p>
        </div>
    </div>
</div>