@extends('layouts.public')

@section('title', 'Inicio - MIMUCT')

@push('styles')
    @vite('resources/css/public/components/gallery-modal.css')
@endpush

@section('content')

    <div class="fixed inset-0 w-full h-full overflow-hidden bg-black -z-20">
        <div class="home-background-slide absolute inset-0 w-full h-full transition-opacity duration-[3000ms] ease-in-out opacity-25"
             style="background-image: url('{{ asset('images/backgrounds/bg1.jpg') }}'); background-size: cover; background-position: center;" ></div>
        <div class="home-background-slide absolute inset-0 w-full h-full transition-opacity duration-[3000ms] ease-in-out opacity-0"
             style="background-image: url('{{ asset('images/backgrounds/bg2.jpg') }}'); background-size: cover; background-position: center;"></div>
        <div class="home-background-slide absolute inset-0 w-full h-full transition-opacity duration-[3000ms] ease-in-out opacity-0"
             style="background-image: url('{{ asset('images/backgrounds/bg3.jpg') }}'); background-size: cover; background-position: center;"></div>
        <div class="home-background-slide absolute inset-0 w-full h-full transition-opacity duration-[3000ms] ease-in-out opacity-0"
             style="background-image: url('{{ asset('images/backgrounds/bg4.jpg') }}'); background-size: cover; background-position: center;"></div>
    </div>


    {{-- 1. Sección Hero --}}
    <div id="hero-section" class="relative w-full h-screen overflow-hidden -mt-20">
        <div id="hero-carousel" class="flex transition-transform duration-700 ease-in-out h-full">
            {{-- Slide 1 --}}
            <div class="w-full flex-shrink-0 h-full relative">
                <img src="{{ asset('images/hero/museo_img1.jpg') }}" onerror="this.src='https://placehold.co/1920x1080/333/FFF?text=Imagen+Museo+1'" alt="Entrada del Museo" class="absolute inset-0 w-full h-full object-cover">
                <div class="absolute inset-0 bg-black bg-opacity-50"></div>
                <div class="absolute inset-0 flex items-center justify-center text-center p-8">
                    <div class="relative z-10 text-white max-w-4xl">
                        <h1 class="text-4xl md:text-6xl font-bold tracking-tight mb-4 drop-shadow-lg font-display">Museo Intercultural Comunitario</h1>
                        <p class="text-xl md:text-2xl text-gray-200 drop-shadow-md">Un espacio donde convergen la historia, el arte y la cultura.</p>
                    </div>
                </div>
            </div>
            {{-- Slide 2 --}}
            <div class="w-full flex-shrink-0 h-full relative">
                <img src="{{ asset('images/hero/museo_img2.jpg') }}" onerror="this.src='https://placehold.co/1920x1080/444/FFF?text=Imagen+Museo+2'" alt="Exposición de Artefactos" class="absolute inset-0 w-full h-full object-cover">
                <div class="absolute inset-0 bg-black bg-opacity-50"></div>
                <div class="absolute inset-0 flex items-center justify-center text-center p-8">
                    <div class="relative z-10 text-white max-w-4xl">
                        <h1 class="text-4xl md:text-6xl font-bold tracking-tight mb-4 drop-shadow-lg font-display">Explora Nuestras Salas</h1>
                        <p class="text-xl md:text-2xl text-gray-200 drop-shadow-md">Descubre los secretos que guarda cada rincón del museo.</p>
                    </div>
                </div>
            </div>
            {{-- Slide 3 --}}
            <div class="w-full flex-shrink-0 h-full relative">
                <img src="{{ asset('images/hero/museo_img3.jpg') }}" onerror="this.src='https://placehold.co/1920x1080/555/FFF?text=Imagen+Museo+3'" alt="Visita Guiada en el Museo" class="absolute inset-0 w-full h-full object-cover">
                <div class="absolute inset-0 bg-black bg-opacity-50"></div>
                <div class="absolute inset-0 flex items-center justify-center text-center p-8">
                    <div class="relative z-10 text-white max-w-4xl">
                        <h1 class="text-4xl md:text-6xl font-bold tracking-tight mb-4 drop-shadow-lg font-display">Eventos Culturales</h1>
                        <p class="text-xl md:text-2xl text-gray-200 drop-shadow-md">No te pierdas nuestras exposiciones temporales y talleres.</p>
                    </div>
                </div>
            </div>
        </div>
        {{-- Controles del Carrusel --}}
        <button id="carousel-prev" class="absolute top-1/2 left-4 transform -translate-y-1/2 bg-black bg-opacity-40 hover:bg-opacity-60 text-white p-3 rounded-full z-20 transition-all duration-300 focus:outline-none"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg></button>
        <button id="carousel-next" class="absolute top-1/2 right-4 transform -translate-y-1/2 bg-black bg-opacity-40 hover:bg-opacity-60 text-white p-3 rounded-full z-20 transition-all duration-300 focus:outline-none"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg></button>
        <div class="absolute bottom-6 left-1/2 transform -translate-x-1/2 flex space-x-2 z-20">
            <button class="carousel-dot w-3 h-3 bg-white bg-opacity-50 rounded-full hover:bg-opacity-80 transition-all duration-300" data-slide="0"></button>
            <button class="carousel-dot w-3 h-3 bg-white bg-opacity-50 rounded-full hover:bg-opacity-80 transition-all duration-300" data-slide="1"></button>
            <button class="carousel-dot w-3 h-3 bg-white bg-opacity-50 rounded-full hover:bg-opacity-80 transition-all duration-300" data-slide="2"></button>
        </div>
        {{-- Indicador de Scroll --}}
        <a href="#sobre-nosotros" class="absolute bottom-10 left-1/2 -translate-x-1/2 z-30">
            <div class="flex flex-col items-center text-white text-opacity-70 hover:text-opacity-100 transition-opacity duration-300 animate-bounce">
                <span class="text-sm uppercase tracking-widest">Scroll</span>
                <svg class="w-6 h-6 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </div>
        </a>
    </div>


    {{-- 2. Sección Sobre el Museo --}}
    <section id="sobre-nosotros" class="py-16 md:py-24 relative overflow-hidden border-t border-white/10">
        <div id="sobre-bg" class="absolute inset-0 w-full h-full transition-opacity duration-700 ease-in-out opacity-0" style="background-size: cover; background-position: center;">
             <div class="absolute inset-0 bg-black bg-opacity-70"></div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-y-12 gap-x-16 items-center">
                <div class="text-gray-300">
                    <h2 class="text-3xl md:text-4xl font-bold text-white mb-8 drop-shadow-md font-display">
                        Sobre Nuestro Museo
                    </h2>
                    @if($informacion)
                        <h3 class="text-2xl font-semibold text-yellow-400 mb-3 font-display">Misión</h3>
                        <p class="mb-8 text-lg leading-relaxed">{{ $informacion->mision }}</p>
                        <h3 class="text-2xl font-semibold text-yellow-400 mb-3 font-display">Visión</h3>
                        <p class="mb-6 text-lg leading-relaxed">{{ $informacion->vision }}</p>
                    @else
                        <p class="mb-6 text-lg leading-relaxed">La información del museo (misión, visión) se está actualizando. Por favor, vuelve pronto.</p>
                    @endif
                </div>
                <div id="sobre-image-trigger" class="h-72 lg:h-[480px] rounded-xl shadow-2xl overflow-hidden cursor-pointer border border-gray-800" data-bg-image="{{ asset('images/museo_fachada.jpg') }}">
                    <img src="{{ asset('images/museo_fachada.jpg') }}" onerror="this.src='https://placehold.co/600x480/333/FFF?text=Foto+Museo'" alt="Fachada del Museo MIMUCT" class="w-full h-full object-cover transition-transform duration-700 hover:scale-105">
                </div>
            </div>
        </div>
    </section>


    {{-- 3. Sección Explora las Salas --}}
    <section id="salas" class="py-16 md:py-24 relative overflow-hidden border-t border-white/10">
        <div id="salas-bg" class="absolute inset-0 w-full h-full transition-opacity duration-700 ease-in-out opacity-0" style="background-size: cover; background-position: center;">
            <div class="absolute inset-0 bg-black bg-opacity-70"></div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <h2 class="text-3xl font-bold text-center text-white mb-12 drop-shadow-md font-display">
                Explora Nuestras Salas
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                @forelse($salas->take(3) as $sala)
                    {{-- Componente de Tarjeta de Sala --}}
                    <x-public.sala-card :sala="$sala" />
                @empty
                    <p class="text-center text-gray-400 text-lg lg:col-span-3">Actualmente no hay salas para mostrar.</p>
                @endforelse
            </div>
            @if($salas->count() > 3)
                <div class="text-center mt-16">
                    <a href="{{ route('public.salas.index') }}" class="inline-block bg-yellow-600 text-white font-bold py-3 px-8 rounded-full text-lg hover:bg-yellow-500 transition duration-300 shadow-lg hover:shadow-yellow-500/30">
                        Ver Todas las Salas
                    </a>
                </div>
            @endif
        </div>
    </section>


    {{-- 4. Sección Próximos Eventos --}}
    <section id="eventos" class="py-16 md:py-24 relative overflow-hidden border-t border-white/10">
        <div id="eventos-bg" class="absolute inset-0 w-full h-full transition-opacity duration-700 ease-in-out opacity-0" style="background-size: cover; background-position: center;">
             <div class="absolute inset-0 bg-black bg-opacity-70"></div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <h2 class="text-3xl font-bold text-center text-white mb-4 drop-shadow-md font-display">Próximos Eventos</h2>
            <p class="text-center text-gray-400 text-lg max-w-2xl mx-auto mb-12">
                Descubre lo que está por venir. ¡No te pierdas nuestras próximas exposiciones y talleres!
            </p>
            @if($eventosPendientes->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                    @foreach($eventosPendientes as $evento)
                        {{-- Componente de Tarjeta de Evento Pendiente --}}
                        <x-public.evento-card :evento="$evento" />
                    @endforeach
                </div>
            @else
                <p class="text-center text-gray-500 text-lg py-10">No hay eventos próximos programados. ¡Vuelve pronto!</p>
            @endif
        </div>
    </section>


    {{-- 5. Sección Eventos Realizados --}}
    <section id="eventos-realizados" class="py-16 md:py-24 relative overflow-hidden border-t border-white/10">
        <div id="eventos-realizados-bg" class="absolute inset-0 w-full h-full transition-opacity duration-700 ease-in-out opacity-0" style="background-size: cover; background-position: center;">
             <div class="absolute inset-0 bg-black bg-opacity-70"></div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <h2 class="text-3xl font-bold text-center text-white mb-4 drop-shadow-md font-display">Eventos Realizados</h2>
            <p class="text-center text-gray-400 text-lg max-w-2xl mx-auto mb-12">
                Revive los momentos de nuestros eventos pasados a través de nuestras galerías.
            </p>
            @if($eventosRealizados->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                    @foreach($eventosRealizados as $evento)
                        {{-- Componente de Tarjeta de Evento Realizado --}}
                        <x-public.evento-realizado-card :evento="$evento" />
                    @endforeach
                </div>
            @else
                <p class="text-center text-gray-500 text-lg py-10">Aún no hay eventos pasados en nuestra galería.</p>
            @endif
        </div>
    </section>


    {{-- 6. Sección Visítanos --}}
    <section id="visitanos" class="py-16 md:py-24 relative overflow-hidden border-t border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4 drop-shadow-md font-display">
                    Planifica tu Visita
                </h2>
                <p class="text-center text-gray-400 text-lg max-w-2xl mx-auto">
                    Encuentra aquí toda la información que necesitas para tu visita a nuestro museo. ¡Te esperamos!
                </p>
            </div>

            @if(isset($informacion))
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                
                <div class="text-center text-white bg-zinc-900 bg-opacity-50 border border-gray-800 rounded-xl p-8 shadow-xl">
                    <i class="fas fa-clock text-4xl text-yellow-400 mb-6"></i>
                    <h3 class="text-2xl font-bold font-display mb-3">Horarios</h3>
                    <p class="text-gray-300 text-lg leading-relaxed whitespace-pre-line">{{ $informacion->horario ?? 'Información no disponible' }}</p>
                </div>

                <div class="text-center text-white bg-zinc-900 bg-opacity-50 border border-gray-800 rounded-xl p-8 shadow-xl flex flex-col">
                    <i class="fas fa-phone-alt text-4xl text-yellow-400 mb-6"></i>
                    <h3 class="text-2xl font-bold font-display mb-3">Contacto</h3>
                    <p class="text-gray-300 text-lg leading-relaxed mb-6">{{ $informacion->telefono ?? 'Información no disponible' }}</p>
                    
                    <div class="mt-auto border-t border-white/10 pt-6">
                        <h4 class="text-sm font-semibold text-white uppercase mb-4 tracking-wider">Síguenos</h4>
                        <div class="flex justify-center space-x-10">
                            <a href="https://www.facebook.com/profile.php?id=61577924390170" 
                               target="_blank" 
                               class="flex flex-col items-center text-gray-400 hover:text-yellow-400 transition-colors duration-200">
                                <i class="fab fa-facebook text-4xl text-current"></i>
                                <span class="mt-2 text-sm">Facebook</span>
                            </a>
                            <a href="https://www.instagram.com/museo_mimuct/"
                               target="_blank" 
                               class="flex flex-col items-center text-gray-400 hover:text-yellow-400 transition-colors duration-200">
                                <i class="fab fa-instagram text-4xl text-current"></i>
                                <span class="mt-2 text-sm">Instagram</span>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="text-center text-white bg-zinc-900 bg-opacity-50 border border-gray-800 rounded-xl p-8 shadow-xl">
                    <i class="fas fa-map-marker-alt text-4xl text-yellow-400 mb-6"></i>
                    <h3 class="text-2xl font-bold font-display mb-3">Ubicación</h3>
                    <p class="text-gray-300 text-lg leading-relaxed mb-6">{{ $informacion->direccion ?? 'Información no disponible' }}</p>
                    
                    @if($informacion->direccion)
                    <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($informacion->direccion) }}" target="_blank" 
                       class="inline-block bg-yellow-500 text-black font-bold py-3 px-8 rounded-full text-lg hover:bg-yellow-400 transition duration-300 shadow-md">
                        Ver en Mapa
                    </a>
                    @endif
                </div>

            </div>
            @endif
        </div>
    </section>

    <x-public.gallery-modal />

@endsection

@push('scripts')
    
    <script>
        window.MIMUCT_CONFIG = {
            storageUrl: '{{ asset('storage') }}/'
        };
    </script>
    
    @vite(['resources/js/public/components/gallery-modal.js', 'resources/js/public/pages/home.js'])
    
@endpush