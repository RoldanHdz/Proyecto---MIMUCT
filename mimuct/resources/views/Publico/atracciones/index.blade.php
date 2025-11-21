@extends('layouts.public')

@section('title', 'Atracciones Turísticas - MIMUCT')

@push('styles')
    @vite('resources/css/public/atracciones.css')
@endpush

@section('content')

    <div class="fixed inset-0 w-full h-full overflow-hidden bg-black -z-10">
        @php
            $atraccionesConImagen = $atracciones->whereNotNull('imagen_url');
        @endphp

        @if($atraccionesConImagen->isNotEmpty())
            @foreach($atraccionesConImagen as $index => $atraccion)
                <div class="atraccion-background-slide absolute inset-0 w-full h-full transition-opacity duration-[2000ms] ease-in-out {{ $index === 0 ? 'opacity-40' : 'opacity-0' }}"
                     style="background-image: url('{{ asset('storage/' . $atraccion->imagen_url) }}'); background-size: cover; background-position: center;">
                </div>
            @endforeach
        @else
            <div class="absolute inset-0 w-full h-full opacity-40"
                 style="background-image: url('{{ asset('images/backgrounds/bg1.jpg') }}'); background-size: cover; background-position: center;"></div>
        @endif
        <div class="absolute inset-0 bg-black bg-opacity-60"></div> 
    </div>

    <div class="py-16 md:py-24 relative"> 
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            {{-- Título y Subtítulo --}}
            <div class="text-center mb-16">
                <h1 class="text-4xl md:text-6xl font-bold text-white mb-6 drop-shadow-lg font-display">
                    Atracciones Turísticas
                </h1>
                <p class="text-xl text-gray-200 max-w-3xl mx-auto drop-shadow-md leading-relaxed">
                    La historia del museo se extiende más allá de sus muros. Descubre los lugares de interés cultural y natural que Tlatlauquitepec ofrece.
                </p>
            </div>
            
            {{-- Grid Principal --}}
            <div id="atracciones-grid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-3 gap-8">
                
                @forelse($atracciones as $atraccion)
                    {{-- Componente de Tarjeta de Atracción --}}
                    <x-public.atraccion-card :atraccion="$atraccion" />
                @empty
                    <div class="col-span-full text-center py-20 bg-zinc-900 bg-opacity-50 rounded-lg">
                        <p class="text-gray-300 text-xl">Actualmente no hay atracciones disponibles para mostrar.</p>
                    </div>
                @endforelse

                {{-- Panel de Detalles (Rellenado por JS) --}}
                <div id="atraccion-details-container" class="lg:col-span-3 md:col-span-3 sm:col-span-2 col-span-1 hidden">
                    <div class="mt-6 p-6 md:p-8 bg-zinc-900 bg-opacity-80 backdrop-blur-xl rounded-2xl border border-white/10 relative">
                        <button id="close-details-btn" type="button" class="absolute top-4 right-4 text-gray-500 hover:text-white transition-colors z-10">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                        <div id="atraccion-details-content" class="flex flex-col md:flex-row gap-6 md:gap-8 md:items-center">
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>

@endsection

@push('scripts')
    @vite('resources/js/public/pages/atracciones.js')
@endpush