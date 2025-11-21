{{--
    Componente: Modal de Galería
    Descripción: Modal reutilizable para mostrar galerías de imágenes de eventos realizados.
--}}
<div id="gallery-modal" class="fixed inset-0 z-[100] flex items-center justify-center p-0 md:p-4 hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    
    {{-- Backdrop oscuro --}}
    <div id="gallery-modal-backdrop" class="fixed inset-0 bg-black bg-opacity-90 transition-opacity"></div>
    
    {{-- Contenedor del Modal --}}
    <div id="gallery-modal-container" class="relative z-10 w-full h-full md:h-auto md:max-w-6xl md:max-h-[90vh] bg-black shadow-2xl overflow-hidden flex flex-col md:flex-row md:rounded-xl opacity-0 -translate-y-10 border border-white/10">
        
        {{-- Columna 1: Carrusel de Imágenes (Sin cambios) --}}
        <div class="relative flex-grow h-3/5 md:h-auto overflow-hidden bg-black flex items-center justify-center">
            <div id="modal-carousel-content" class="flex h-full w-full">
                {{-- Las imágenes se inyectan aquí vía JS --}}
            </div>
            <button id="modal-carousel-prev" class="absolute top-1/2 left-4 transform -translate-y-1/2 bg-black bg-opacity-50 hover:bg-opacity-80 text-white p-3 rounded-full z-20 transition-all duration-300 focus:outline-none border border-white/20"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg></button>
            <button id="modal-carousel-next" class="absolute top-1/2 right-4 transform -translate-y-1/2 bg-black bg-opacity-50 hover:bg-opacity-80 text-white p-3 rounded-full z-20 transition-all duration-300 focus:outline-none border border-white/20"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg></button>
            <div id="modal-counter" class="absolute bottom-4 left-1/2 transform -translate-x-1/2 bg-black bg-opacity-70 text-white text-sm px-4 py-1 rounded-full border border-white/20">1 / 1</div>
        </div>

        {{-- 
            Columna 2: Información del Evento
        --}}
        <div class="w-full md:w-1/3 lg:w-1/4 h-2/5 md:h-auto flex-shrink-0 flex flex-col p-8 overflow-y-auto bg-zinc-900 border-l border-zinc-800 dark-scrollbar">
            
            {{-- Botón de Cierre --}}
            <button id="modal-close-btn" class="absolute top-4 right-4 md:relative md:top-0 md:right-0 text-gray-400 hover:text-white transition-colors self-end mb-6">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
            
            {{-- Contenido de Texto --}}
            <div class="text-white">
                <h3 id="modal-title-text" class="text-3xl font-bold mb-3 leading-tight font-display text-white">
                    Título del Evento
                </h3>
                <p id="modal-fecha" class="text-sm font-bold text-yellow-500 mb-6 uppercase tracking-wider">
                    Fecha
                </p>
                
                <div class="text-sm text-gray-300 leading-relaxed">
                    <p id="modal-descripcion" class="break-words whitespace-pre-wrap">Descripción del evento...</p>
                </div>
            </div>
        </div>

    </div>
</div>