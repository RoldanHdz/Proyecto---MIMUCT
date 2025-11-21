{{--
    Componente: Navegación del Panel de Administración
                Contiene el logo y el botón de logout.
--}}
<header class="bg-black shadow-md sticky top-0 z-50 flex-shrink-0">
    <nav class="flex items-center justify-between py-6 px-4 lg:px-8" aria-label="Global">
        
        {{-- Izquierda: Logo --}}
        <div>
            <a href="{{ route('admin.dashboard') }}">
                <img class="h-16 w-auto" src="{{ asset('images/logos/mimuct_logo.png') }}" alt="Logo Museo">
            </a>
        </div>
        
        {{-- Derecha: Botón de Cerrar Sesión --}}
        <div class="flex">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" 
                        class="group flex items-center space-x-2 text-gray-400 hover:text-red-600 transition-colors duration-200" 
                        title="Cerrar Sesión">
                    
                    {{-- 1. El icono (siempre visible) --}}
                    <i class="fas fa-sign-out-alt fa-lg"></i>
                    
                    {{-- 2. El texto (oculto por defecto, aparece en hover) --}}
                    <span class="text-base font-semibold hidden group-hover:inline">
                        Cerrar Sesión
                    </span>
                </button>
            </form>
        </div>

    </nav>
</header>