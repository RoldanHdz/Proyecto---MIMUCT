@props(['atraccion'])

{{--
    Componente: Tarjeta de Atracción (para la vista índice)
    Descripción: Muestra una tarjeta interactiva con la imagen y el nombre de la atracción. Al hacer clic, se puede mostrar más información en un modal.
--}}
<button type="button" 
    class="atraccion-card group relative rounded-xl overflow-hidden shadow-2xl block transition-all duration-300 border border-gray-800 hover:border-yellow-400/30 hover:shadow-2xl hover:shadow-yellow-400/10 hover:-translate-y-1"
    data-nombre="{{ $atraccion->nombre }}"
    data-descripcion="{{ $atraccion->descripcion ?? 'No hay descripción disponible.' }}"
    data-ubicacion="{{ $atraccion->ubicacion }}"
    data-imagen="{{ $atraccion->imagen_url ? asset('storage/' . $atraccion->imagen_url) : 'https://placehold.co/1600x900/555/FFF?text=Atraccion' }}">
    
    {{-- Contenedor 16:9 con imagen --}}
    <div class="relative w-full aspect-video">
        <img src="{{ $atraccion->imagen_url ? asset('storage/' . $atraccion->imagen_url) : 'https://placehold.co/1600x900/555/FFF?text=Atraccion' }}" 
             alt="{{ $atraccion->nombre }}" 
             class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 ease-in-out group-hover:scale-105">
    </div>
    
    {{-- Gradiente con título --}}
    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent"></div>
    <div class="absolute inset-0 flex flex-col justify-end p-6">
        <h3 class="text-white text-2xl font-bold drop-shadow-lg leading-tight font-display">{{ $atraccion->nombre }}</h3>
    </div>
</button>