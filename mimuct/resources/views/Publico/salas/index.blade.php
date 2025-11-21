@extends('layouts.public')

@section('title', 'Salas del Museo - MIMUCT')

@section('content')


    <div class="fixed inset-0 w-full h-full overflow-hidden bg-black -z-10">
        @foreach($salas as $index => $sala)
            @if($sala->imagen_url)
                <div class="sala-background-slide absolute inset-0 w-full h-full transition-opacity duration-[2000ms] ease-in-out {{ $index === 0 ? 'opacity-40' : 'opacity-0' }}"
                     style="background-image: url('{{ asset('storage/' . $sala->imagen_url) }}'); background-size: cover; background-position: center;">
                </div>
            @endif
        @endforeach
        <div class="absolute inset-0 bg-black bg-opacity-60"></div> 
    </div>

    {{-- Contenido Principal --}}
    <div class="py-16 md:py-24 relative"> 
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            {{-- Título y Descripción --}}
            <div class="text-center mb-16">
                <h1 class="text-4xl md:text-6xl font-bold text-white mb-6 drop-shadow-lg font-display">
                    Nuestras Salas
                </h1>
                <p class="text-xl text-gray-200 max-w-3xl mx-auto drop-shadow-md leading-relaxed">
                    Cada sala ofrece un viaje único a través de la historia y la cultura. 
                    Adéntrate en nuestras colecciones permanentes y descubre los tesoros que resguardamos.
                </p>
            </div>
            
            {{-- Grid de Salas --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                @forelse($salas as $sala)
                    {{-- Reutilizamos el componente de tarjeta de sala creado para la home --}}
                    <x-public.sala-card :sala="$sala" />
                @empty
                    <div class="col-span-full text-center py-20 bg-black bg-opacity-50 rounded-lg">
                        <p class="text-gray-300 text-xl">Actualmente no hay salas disponibles para mostrar.</p>
                    </div>
                @endforelse
            </div>

        </div>
    </div>

@endsection

@push('scripts')
    @vite('resources/js/public/pages/salas.js')
@endpush