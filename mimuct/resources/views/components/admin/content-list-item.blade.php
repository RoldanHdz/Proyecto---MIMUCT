{{--
Componente: Fila de Listado de Contenido (Admin)
Muestra un icono/imagen, título, subtítulos y acciones.
--}}
@props(['item', 'imagePath' => null, 'iconClass' => null, 'subtitle', 'badges' => null])

<div class="p-4 sm:p-6 flex flex-col md:flex-row items-start md:items-center justify-between gap-4 border-b last:border-b-0 transition-all duration-300 hover:bg-yellow-50/50">
    
    {{-- Columna 1: Icono/Imagen y Título --}}
    <div class="flex items-center gap-4 w-full md:w-3/5">
        
        {{-- Lógica de Icono/Imagen --}}
        <div class="flex-shrink-0">
            @if($iconClass)
                {{-- Si se proporciona un ícono, mostrarlo (para Usuarios, etc.) --}}
                <span class="inline-flex items-center justify-center h-16 w-16 md:h-20 md:w-20 rounded-lg bg-indigo-100 text-indigo-600 border border-indigo-200">
                    <i class="{{ $iconClass }} fa-2x fa-fw"></i>
                </span>
            @elseif($imagePath)
                {{-- Si se proporciona una imagen, mostrarla (para Atracciones, Piezas, etc.) --}}
                <img src="{{ $imagePath }}" alt="Imagen de {{ $item->nombre ?? $item->titulo ?? $item->name }}" 
                     class="h-16 w-16 md:h-20 md:w-20 rounded-lg object-cover border border-gray-200">
            @endif
        </div>
        
        {{-- Título y Subtítulo --}}
        <div>
            <h3 class="text-lg md:text-xl font-semibold text-gray-900 leading-tight">
                {{-- CORRECCIÓN: Añadido '?? $item->name' para que funcione con el modelo User --}}
                {{ $item->nombre ?? $item->titulo ?? $item->name }}
            </h3>
            <p class="text-sm text-gray-500 mt-1">
                {{ $subtitle }}
            </p>
            
            @if(isset($badges))
                <div class="mt-2 flex flex-wrap gap-2">
                    {{ $badges }}
                </div>
            @endif
        </div>
    </div>
    
    {{-- Columna 2: Slot principal (Datos Adicionales) --}}
    <div class="hidden lg:block text-sm text-gray-600 w-full md:w-2/5 md:px-4">
        {{ $slot }}
    </div>

    {{-- Columna 3: Slot de Acciones --}}
    <div class="flex flex-shrink-0 items-center space-x-3 w-full md:w-auto justify-end">
        {{ $actions }}
    </div>
</div>