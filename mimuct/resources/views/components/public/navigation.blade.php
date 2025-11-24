{{--
    Componente: Barra de Navegación Pública (Responsiva)
    Descripción: Muestra la barra de navegación superior con enlaces a las secciones principales.
    Incluye botón de menú móvil (hamburguesa) para pantallas pequeñas.
--}}
<nav id="main-nav" class="bg-black sticky top-0 z-50 flex-shrink-0 transition-all duration-300 ease-in-out border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            
            {{-- Columna Izquierda: Logo --}}
            <div class="flex-shrink-0 flex items-center">
                <a href="{{ route('home') }}">
                    <img class="h-12 w-auto" src="{{ asset('images/logos/tlatla.png') }}" alt="Logo MIMUCT">
                </a>
            </div>
            
            {{-- Columna Central: Navegación (Escritorio) --}}
            <div class="hidden md:block">
                <div class="ml-10 flex items-baseline space-x-6">
                    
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

            {{-- Columna Derecha: Logo (Escritorio) --}}
            <div class="hidden md:block flex-shrink-0">
                <img class="h-12 w-auto" src="{{ asset('images/logos/mimu.png') }}" alt="Logo MIMUCT">
            </div>

            {{-- Botón de Menú Móvil (Hamburguesa) --}}
            <div class="-mr-2 flex md:hidden">
                <button id="mobile-menu-btn" type="button" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-white hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-gray-800 focus:ring-white" aria-controls="mobile-menu" aria-expanded="false">
                    <span class="sr-only">Abrir menú principal</span>
                    {{-- Icono de menú (cerrado) --}}
                    <svg id="mobile-icon-open" class="block h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    {{-- Icono de menú (abierto) --}}
                    <svg id="mobile-icon-close" class="hidden h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Menú Móvil (Desplegable) --}}
    {{-- Controlado por navigation.js --}}
    <div class="hidden md:hidden bg-black border-t border-white/10" id="mobile-menu">
        <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
            <a href="{{ route('home') }}" 
               class="{{ Route::is('home') ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }} block px-3 py-2 rounded-md text-base font-medium">
               Inicio
            </a>
            <a href="{{ route('public.eventos.index') }}" 
               class="{{ Route::is('public.eventos.*') ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }} block px-3 py-2 rounded-md text-base font-medium">
               Eventos
            </a>
            <a href="{{ route('public.salas.index') }}" 
               class="{{ Route::is('public.salas.*') ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }} block px-3 py-2 rounded-md text-base font-medium">
               Salas
            </a>
            <a href="{{ route('public.atracciones.index') }}" 
               class="{{ Route::is('public.atracciones.*') ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }} block px-3 py-2 rounded-md text-base font-medium">
               Atracciones
            </a>
            
            <a href="{{ route('public.escaner') }}" class="text-yellow-400 hover:bg-gray-800 block px-3 py-2 rounded-md text-base font-bold">
                <i class="fas fa-qrcode mr-2"></i> Escanear Pieza
            </a>
        </div>
    </div>
</nav>