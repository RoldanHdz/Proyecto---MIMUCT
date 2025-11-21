@extends('layouts.public')

@section('title', 'Escáner de Piezas')

@push('styles')
    @vite('resources/css/public/escaner.css')
@endpush

@section('content')

    {{-- Contenedor principal que centra el contenido en la pantalla --}}
    <div class="relative flex flex-col items-center justify-center min-h-[calc(100vh-160px)] py-12 px-4 overflow-hidden -mt-20">

        {{-- 1. CONTENEDOR DE BIENVENIDA (Estado Inicial) --}}
        <div id="welcome-container" class="w-full max-w-lg mx-auto text-center transition-all duration-500 ease-in-out">
            <i class="fas fa-qrcode text-7xl text-yellow-400 mb-6"></i>
            <h1 class="text-4xl md:text-6xl font-bold text-white mb-6 font-display opacity-0 fade-in">
                Escáner Interactivo
            </h1>
            <p class="text-xl text-gray-200 leading-relaxed mb-10 opacity-0 fade-in-up delay-300">
                Apunta la cámara de tu dispositivo al código QR de una pieza para descubrir su historia.
            </p>
            <button id="start-scan-btn" class="inline-flex items-center bg-yellow-500 text-black font-bold py-3 px-10 rounded-full text-lg hover:bg-yellow-400 transition duration-300 shadow-md transform hover:scale-105 opacity-0 fade-in-up delay-600">
                <i class="fas fa-camera mr-3"></i>
                Activar Escáner
            </button>
        </div>

        {{-- 2. CONTENEDOR DEL ESCÁNER (Oculto) --}}
        <div id="scanner-container" class="w-full max-w-lg mx-auto text-center hidden opacity-0 transition-all duration-500 ease-in-out">
            <p class="text-gray-300 text-lg mb-6">Apunta la cámara al código QR de la pieza.</p>
            
            <div id="qr-reader" class="w-full bg-black rounded-lg shadow-2xl overflow-hidden border-2 border-gray-800"></div>
            
            <button id="cancel-scan-btn" class="mt-8 text-gray-400 hover:text-white transition-colors text-lg">
                <i class="fas fa-times mr-2"></i>
                Cancelar
            </button>
        </div>

    </div>

    {{-- 3. MODAL DE RESULTADOS (Componente) --}}
    <x-public.pieza-modal />

@endsection

@push('scripts')
    {{-- Librería para escanear QR (CDN) --}}
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

    <script>
        window.MIMUCT_CONFIG = {
            storageUrl: '{{ asset('storage') }}/'
        };
    </script>

    {{-- Carga el JS de esta página (compilado por Vite) --}}
    @vite('resources/js/public/pages/escaner.js')
@endpush