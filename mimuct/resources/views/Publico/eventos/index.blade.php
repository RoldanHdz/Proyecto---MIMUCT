@extends('layouts.public')

@section('title', 'Agenda de Eventos - MIMUCT')

@push('styles')
    @vite('resources/css/public/components/gallery-modal.css')
@endpush

@section('content')

    {{-- Fondo Dinámico --}}
    <div class="fixed inset-0 w-full h-full overflow-hidden bg-black -z-10">
        @forelse($backgroundImages as $index => $imageUrl)
            <div class="event-background-slide absolute inset-0 w-full h-full transition-opacity duration-[2000ms] ease-in-out {{ $index === 0 ? 'opacity-40' : 'opacity-0' }}"
                 style="background-image: url('{{ asset('storage/' . $imageUrl) }}'); background-size: cover; background-position: center;">
            </div>
        @empty
            {{-- Fallback si no hay imágenes --}}
            <div class="event-background-slide absolute inset-0 w-full h-full opacity-40"
                 style="background-image: url('{{ asset('images/backgrounds/bg3.jpg') }}'); background-size: cover; background-position: center;">
            </div>
        @endforelse
        <div class="absolute inset-0 bg-black bg-opacity-80"></div> 
    </div>


    <div class="relative min-h-screen">
        {{-- Encabezado de la Página --}}
        <div class="py-16 md:py-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h1 class="text-4xl md:text-6xl font-bold text-white mb-6 drop-shadow-lg font-display">
                    Agenda de Eventos
                </h1>
                <p class="text-xl text-gray-200 max-w-3xl mx-auto drop-shadow-md leading-relaxed">
                    Explora nuestras próximas actividades y revive los mejores momentos de nuestros eventos pasados.
                </p>
            </div>
        </div>

        {{-- Sección Próximos Eventos --}}
        <section class="py-16 md:py-20 relative">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 z-10">
                <h2 class="text-3xl font-bold text-center text-white mb-4 drop-shadow-md font-display">
                    Próximos Eventos
                </h2>
                <p class="text-center text-gray-400 text-lg max-w-2xl mx-auto mb-12">
                    ¡No te pierdas nuestras próximas exposiciones, talleres y actividades!
                </p>
                
                @if($eventosPendientes->isNotEmpty())
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                        {{-- Usamos el mismo componente que en la Home --}}
                        @foreach($eventosPendientes as $evento)
                            <x-public.evento-card :evento="$evento" />
                        @endforeach
                    </div>
                @else
                    <div class="text-center text-gray-500 text-lg py-10 bg-black bg-opacity-30 rounded-lg">
                        <p>No hay eventos próximos programados. ¡Vuelve pronto!</p>
                    </div>
                @endif
            </div>
        </section>

        {{-- Sección Eventos Realizados --}}
        <section class="py-16 md:py-20 relative border-t border-white/10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 z-10">
                <h2 class="text-3xl font-bold text-center text-white mb-4 drop-shadow-md font-display">
                    Galería de Eventos Realizados
                </h2>
                <p class="text-center text-gray-400 text-lg max-w-2xl mx-auto mb-12">
                    Revive los momentos de nuestros eventos pasados. Haz clic para ver la galería.
                </p>

                @if($eventosRealizados->isNotEmpty())
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                        @foreach($eventosRealizados as $evento)
                            <x-public.evento-realizado-card :evento="$evento" />
                        @endforeach
                    </div>
                @else
                    <div class="text-center text-gray-500 text-lg py-10 bg-black bg-opacity-30 rounded-lg">
                        <p>Aún no hay eventos pasados en nuestra galería.</p>
                    </div>
                @endif
            </div>
        </section>

    </div>

    <x-public.gallery-modal />

@endsection

@push('scripts')
    {{-- Pasa la URL de storage al JS --}}
    <script>
        window.MIMUCT_CONFIG = {
            storageUrl: '{{ asset('storage') }}/'
        };
    </script>
    
    {{-- 
    Carga el JS que maneja el Modal de Galería y la Página de Eventos
    --}}
    @vite(['resources/js/public/components/gallery-modal.js', 'resources/js/public/pages/eventos.js'])
@endpush