@props(['sala'])
{{--
    Componente: Tarjeta de Sala (para la vista índice)
    Descripción: Muestra una tarjeta interactiva con la imagen y el nombre de la sala. Al hacer clic, lleva a la página de detalles de la sala.
--}}
<a href="{{ route('public.salas.show', $sala) }}" 
   class="sala-card group relative rounded-xl overflow-hidden shadow-2xl block h-[450px] transform hover:-translate-y-2 transition-all duration-500 border border-gray-800" 
   data-bg-image="{{ $sala->imagen_url ? asset('storage/' . $sala->imagen_url) : '' }}">
    
    <img src="{{ $sala->imagen_url ? asset('storage/' . $sala->imagen_url) : 'https://placehold.co/400x500/333/FFF?text=Sala' }}" 
         alt="{{ $sala->nombre }}" 
         class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700 ease-in-out">
    
    <div class="absolute inset-0 bg-gradient-to-t from-black via-black/50 to-transparent opacity-80 group-hover:opacity-95 transition-opacity duration-300"></div>
    <div class="absolute inset-0 flex flex-col justify-end p-8">
        <div class="transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
            <h3 class="text-white text-3xl font-bold drop-shadow-lg mb-3 leading-tight font-display">{{ $sala->nombre }}</h3>
            <p class="text-gray-200 text-base opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-100">
            </p>
            <div class="mt-6 inline-flex items-center text-yellow-400 font-bold tracking-wide uppercase text-sm">
                Explorar Sala 
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2 transform group-hover:translate-x-2 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                </svg>
            </div>
        </div>
    </div>
</a>