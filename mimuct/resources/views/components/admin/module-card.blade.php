@props(['route', 'title', 'description', 'iconClass', 'colorClass'])

{{--
    Componente: Tarjeta de Módulo de Gestión (Dashboard)
--}}
<a href="{{ $route }}"
   {{ $attributes->merge(['class' => 'dashboard-card group flex flex-col rounded-xl bg-white shadow-md transition duration-300 ease-in-out hover:shadow-lg transform hover:-translate-y-1']) }}>
    
    <div class="p-6 flex justify-center items-center bg-gray-50 rounded-t-xl">
        {{-- Icono: Usa la clase de color dinámica --}}
        <div class="{{ $colorClass }} rounded-full p-4">
            <i class="{{ $iconClass }} fa-2x fa-fw"></i>
        </div>
    </div>
    
    <div class="p-6 text-center">
        <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $title }}</h3>
        <p class="text-sm text-gray-600">{{ $description }}</p>
    </div>
</a>