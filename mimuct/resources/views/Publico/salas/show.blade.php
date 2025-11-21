@extends('layouts.public')

@section('title', $sala->nombre . ' - MIMUCT')

@push('styles')
    @vite('resources/css/public/components/sala-show-base.css')
@endpush

@section('content')

    {{-- Fondo Dinámico --}}
    <div class="fixed inset-0 w-full h-full overflow-hidden bg-black -z-20">
        @php
            $piezasConImagen = $sala->piezas->whereNotNull('imagen_url');
        @endphp

        @if($piezasConImagen->isNotEmpty())
            {{-- Slideshow de las piezas (controlado por sala-show.js) --}}
            @foreach($piezasConImagen as $index => $pieza)
                <div class="home-background-slide absolute inset-0 w-full h-full transition-opacity duration-[3000ms] ease-in-out {{ $index === 0 ? 'opacity-40' : 'opacity-0' }}"
                     style="background-image: url('{{ asset('storage/' . $pieza->imagen_url) }}'); background-size: cover; background-position: center;"></div>
            @endforeach
        @else
            {{-- Fallback: Imagen principal de la sala o imagen por defecto --}}
            <div class="absolute inset-0 w-full h-full opacity-40"
                 style="background-image: url('{{ $sala->imagen_url ? asset('storage/' . $sala->imagen_url) : asset('images/backgrounds/bg1.jpg') }}'); background-size: cover; background-position: center;"></div>
        @endif

        <div class="absolute inset-0 bg-black bg-opacity-80"></div> 
    </div>


    {{-- Hero de la Sala y Título --}}
    <div class="relative h-[40vh] md:h-[50vh] bg-gray-900 -mt-20 flex flex-col justify-center text-center">
        <img src="{{ $sala->imagen_url ? asset('storage/' . $sala->imagen_url) : 'https://placehold.co/1920x1080/444/FFF?text=Sala' }}"
             alt="Imagen de {{ $sala->nombre }}"
             class="absolute inset-0 w-full h-full object-cover opacity-50">
        <div class="absolute inset-x-0 bottom-0 h-32 bg-gradient-to-t from-black/60 to-transparent"></div>
        
        <div class="relative z-10 px-4 pt-24 md:pt-32">
            <h1 class="text-4xl md:text-6xl lg:text-7xl font-bold text-white mb-4 font-display leading-tight"
                style="text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.8);">
                {{ $sala->nombre }}
            </h1>
        </div>
    </div>


    {{-- Vista 360° (Si está disponible) --}}
    @php $embed360Url = $sala->getEmbed360UrlAttribute(); @endphp
    @if($embed360Url)
    <section id="vista-360" class="py-16 md:py-24 relative border-t border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-8 font-display text-center">¡Explora la Sala en 360°!</h2>
            
            <div class="relative w-full rounded-lg shadow-2xl overflow-hidden border-2 border-gray-800" 
                 style="padding-top: 56.25%;"> {{-- Aspect ratio 16:9 --}}
                <iframe src="{{ $embed360Url }}" class="absolute inset-0 w-full h-full" allowfullscreen></iframe>
            </div>
            <p class="text-base text-gray-400 mt-4 text-center">Toca y arrastra para explorar cada rincón de la sala (Cortesía de Kuula).</p>
        </div>
    </section>
    @endif


    {{-- Contenido Principal --}}
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-24 border-t border-white/10 pt-16 md:pt-24">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8 xl:gap-12">

            {{-- Barra Lateral --}}
            <aside class="lg:col-span-1 lg:sticky lg:top-28 h-fit">
                <div class="bg-zinc-900 bg-opacity-80 backdrop-blur-md rounded-xl shadow-2xl border border-white/10 p-6">
                    <nav>
                        <h3 class="text-sm font-bold text-yellow-500 uppercase tracking-wider mb-4">Contenido de la Sala</h3>
                        <ul class="space-y-3">
                            <li><a href="#descripcion" class="text-gray-300 hover:text-white transition-colors duration-300 text-lg">Descripción</a></li>
                            @if($sala->video_url)
                            <li><a href="#video" class="text-gray-300 hover:text-white transition-colors duration-300 text-lg">Video</a></li>
                            @endif
                            @if($sala->piezas->isNotEmpty())
                            <li><a href="#piezas" class="text-gray-300 hover:text-white transition-colors duration-300 text-lg">Piezas Destacadas</a></li>
                            @endif
                            @if($sala->atracciones->isNotEmpty())
                            <li><a href="#atracciones" class="text-gray-300 hover:text-white transition-colors duration-300 text-lg">Atracciones</a></li>
                            @endif
                        </ul>
                    </nav>
                </div>
            </aside>

            {{-- Área de Contenido Principal --}}
            <main class="lg:col-span-3 space-y-20">

                <section id="descripcion">
                    <h2 class="text-3xl font-bold text-white mb-6 font-display">Descripción de la Sala</h2>
                    <div class="prose prose-lg prose-invert text-gray-300 max-w-none leading-relaxed">
                        <p>{{ $sala->descripcion ?? 'Esta sala aún no tiene una descripción detallada.' }}</p>
                    </div>
                </section>

                @if($sala->video_url)
                <section id="video">
                    <h2 class="text-3xl font-bold text-white mb-6 font-display">Video Sobre la Sala</h2>
                    <div class="max-w-xl mx-auto">
                        <div class="aspect-w-16 aspect-h-9 rounded-lg shadow-xl overflow-hidden border border-gray-800">
                            <video controls class="w-full h-full object-cover">
                                <source src="{{ asset('storage/' . $sala->video_url) }}" type="video/mp4">
                                Tu navegador no soporta el tag de video.
                            </video>
                        </div>
                    </div>
                </section>
                @endif

                @if($sala->piezas->isNotEmpty())
                <section id="piezas">
                    <h2 class="text-3xl font-bold text-white mb-4 font-display">Piezas Destacadas</h2>
                    <p class="text-lg text-gray-300 max-w-2xl mb-10 leading-relaxed">
                        Explora los objetos más icónicos de esta sala. Utiliza el escáner QR de tu dispositivo para descubrir más sobre cada pieza.
                    </p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                        @foreach($sala->piezas as $pieza)
                            {{-- Componente de Tarjeta de Pieza (Lienzo) --}}
                            <x-public.pieza-detail-card :pieza="$pieza" />
                        @endforeach
                    </div>
                </section>
                @endif

                @if($sala->atracciones->isNotEmpty())
                <section id="atracciones">
                    <h2 class="text-3xl font-bold text-white mb-4 font-display">Atracciones Relacionadas</h2>
                    <p class="text-lg text-gray-300 max-w-2xl mb-10 leading-relaxed">
                        La historia de esta sala continúa afuera. Descubre atracciones turísticas y lugares de interés cercanos.
                    </p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                        @foreach($sala->atracciones as $atraccion)
                            <x-public.atraccion-detail-card :atraccion="$atraccion" />
                        @endforeach
                    </div>
                </section>
                @endif

            </main>
        </div>
    </div>

@endsection

@push('scripts')
    {{-- Carga el JS de esta página (compilado por Vite) --}}
    @vite('resources/js/public/pages/sala-show.js')
@endpush