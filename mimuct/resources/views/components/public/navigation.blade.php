{{--
    Componente: Barra de Navegación Pública
    Descripción: Muestra la barra de navegación superior con enlaces a las secciones principales del sitio web.
--}}
<nav id="main-nav" class="bg-black sticky top-0 z-50 flex-shrink-0 transition-all duration-300 ease-in-out border-b border-white/10">
    <div class="px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            
            {{-- Columna Izquierda: Logo --}}
            <div class="flex-shrink-0">
                <a href="{{ route('home') }}">
                    <img class="h-12 w-auto" src="{{ asset('images/logos/tlatla.png') }}" alt="Logo MIMUCT">
                </a>
            </div>
            
            {{-- Columna Central: Navegación --}}
            <div class="hidden md:block">
                <div class="flex items-baseline space-x-6">
                    
                    {{-- 1. Enlace INICIO --}}
                    <a href="{{ route('home') }}" 
                       class="{{ Route::is('home') ? 'text-yellow-400 font-bold' : 'text-gray-300 hover:text-yellow-400 font-medium' }} px-3 py-2 rounded-md text-base transition-colors">
                        Inicio
                    </a>
                    
                    {{-- 2. Enlace EVENTOS --}}
                    <a href="{{ route('public.eventos.index') }}" 
                       class="{{ Route::is('public.eventos.*') ? 'text-yellow-400 font-bold' : 'text-gray-300 hover:text-yellow-400 font-medium' }} px-3 py-2 rounded-md text-base transition-colors">
                        Eventos
                    </a>
                    
                    {{-- 3. Enlace SALAS --}}
                    <a href="{{ route('public.salas.index') }}" 
                       class="{{ Route::is('public.salas.*') ? 'text-yellow-400 font-bold' : 'text-gray-300 hover:text-yellow-400 font-medium' }} px-3 py-2 rounded-md text-base transition-colors">
                        Salas
                    </a>

                    {{-- 4. Enlace ATRACCIONES --}}
                    <a href="{{ route('public.atracciones.index') }}" 
                       class="{{ Route::is('public.atracciones.*') ? 'text-yellow-400 font-bold' : 'text-gray-300 hover:text-yellow-400 font-medium' }} px-3 py-2 rounded-md text-base transition-colors">
                        Atracciones
                    </a>
                    
                    {{-- 5. Enlace ESCANEAR --}}
                    <a href="{{ route('public.escaner') }}" 
                       class="flex items-center text-yellow-400 hover:text-yellow-300 px-3 py-2 rounded-md text-base transition-colors {{ Route::is('public.escaner') ? 'font-black' : 'font-bold' }}">
                        <i class="fas fa-qrcode mr-2"></i>
                        Escanear Pieza
                    </a>
                </div>
            </div>

            {{-- Columna Derecha: Logo --}}
            <div class="hidden md:block flex-shrink-0">
                <img class="h-12 w-auto" src="{{ asset('images/logos/mimu.png') }}" alt="Logo MIMUCT">
            </div>

        </div>
    </div>
</nav>