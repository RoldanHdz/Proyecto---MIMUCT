
@props(['title', 'routeCreate', 'entityName'])

<div class="py-12">
    <div class="w-full mx-auto sm:px-6 lg:px-8">
        
        {{-- Encabezado: Botones y Título --}}
        <div class="flex flex-col sm:flex-row justify-between items-center mb-8 gap-4">
            
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg font-semibold text-sm text-gray-700 uppercase tracking-widest hover:bg-gray-200 transition ease-in-out duration-150 order-2 sm:order-1 w-full sm:w-auto justify-center shadow-sm">
                <i class="fas fa-arrow-left w-4 h-4 mr-2"></i>
                Volver al Dashboard
            </a>

            <h1 class="text-3xl md:text-4xl font-bold text-gray-800 text-center flex-grow order-1 sm:order-2 px-4">
                {{ $title }}
            </h1>

            <a href="{{ route($routeCreate) }}" class="inline-flex justify-center items-center py-3 px-6 border border-transparent shadow-xl text-lg font-medium rounded-lg text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition duration-150 ease-in-out transform hover:scale-[1.02] order-3 sm:order-3 w-full sm:w-auto">
                <svg class="w-5 h-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"> <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /> </svg>
                Crear Nueva {{ $entityName }}
            </a>
        </div>
        
        {{-- Mensaje de éxito (Sesión Flash) --}}
        @if(session('success'))
            <div class="mb-4 px-4 py-3 rounded-lg relative bg-green-100 border border-green-400 text-green-700 shadow-md" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        {{ $slot }}

    </div>
</div>