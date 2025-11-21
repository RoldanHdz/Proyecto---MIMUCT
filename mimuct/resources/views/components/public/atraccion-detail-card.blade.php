@props(['atraccion'])

{{--
    Componente: Tarjeta de Atracción (para la vista Sala Show)
    Descripción: Muestra una tarjeta detallada con la imagen, nombre, descripción y enlace a la ubicación de la atracción.
--}}
<div class="group relative rounded-xl overflow-hidden shadow-2xl block h-[450px] transform hover:-translate-y-2 transition-all duration-500 border border-gray-800">
    
    <img src="{{ $atraccion->imagen_url ? asset('storage/' . $atraccion->imagen_url) : 'https://placehold.co/400x500/555/FFF?text=Atraccion' }}" 
         alt="{{ $atraccion->nombre }}" 
         class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700 ease-in-out">
    
    <div class="absolute inset-0 bg-gradient-to-t from-black via-black/50 to-transparent opacity-80 group-hover:opacity-95 transition-opacity duration-300"></div>
    <div class="absolute inset-0 flex flex-col justify-end p-8">
        <div class="transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
            <h3 class="text-white text-3xl font-bold drop-shadow-lg mb-3 leading-tight font-display">{{ $atraccion->nombre }}</h3>
            
            <p class="text-gray-200 text-base opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-100">
                {{ Str::limit($atraccion->descripcion, 100) }}
            </p>

            @if($atraccion->ubicacion)
            <a href="{{ $atraccion->ubicacion }}" 
               target="_blank"
               class="mt-4 inline-block bg-yellow-500 text-black font-bold py-3 px-6 rounded-full text-base hover:bg-yellow-400 transition duration-300 shadow-md opacity-0 group-hover:opacity-100 transform group-hover:scale-100 scale-90 delay-100">
                Ver en Mapa
            </a>
            @endif
        </div>
    </div>
</div>