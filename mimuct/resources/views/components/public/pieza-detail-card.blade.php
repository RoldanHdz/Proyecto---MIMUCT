@props(['pieza'])

{{--
    Componente: Tarjeta de Pieza (para la vista Sala Show)
    Descripción: Muestra una tarjeta detallada con la imagen, nombre, descripción y un recordatorio para usar el escáner de piezas.
--}}
<a href="{{ route('public.escaner') }}" 
   class="group relative rounded-xl overflow-hidden shadow-2xl block h-[450px] transform hover:-translate-y-2 transition-all duration-500 border border-gray-800">
    
    <img src="{{ $pieza->imagen_url ? asset('storage/' . $pieza->imagen_url) : 'https://placehold.co/400x500/555/FFF?text=Pieza' }}" 
         alt="{{ $pieza->nombre }}" 
         class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700 ease-in-out">
    
    <div class="absolute inset-0 bg-gradient-to-t from-black via-black/50 to-transparent opacity-80 group-hover:opacity-95 transition-opacity duration-300"></div>
    <div class="absolute inset-0 flex flex-col justify-end p-8">
        <div class="transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
            <h3 class="text-white text-3xl font-bold drop-shadow-lg mb-3 leading-tight font-display">{{ $pieza->nombre }}</h3>
            
            <p class="text-gray-200 text-base opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-100">
                {{ Str::limit($pieza->descripcion, 100) }}
            </p>
            
            <div class="mt-6 flex items-center text-yellow-400 font-bold tracking-wide uppercase text-sm opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-200">
                <i class="fas fa-qrcode text-xl mr-3"></i>
                <span>Usa el escáner <br>para más detalles</span>
            </div>
        </div>
    </div>
</a>