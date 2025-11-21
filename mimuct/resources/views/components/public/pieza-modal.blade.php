{{--
    Componente: Modal de Resultados de Escáner de Pieza
    Descripción: Modal reutilizable para mostrar información detallada de una pieza escaneada.
--}}
<div id="piezaModal" class="fixed inset-0 flex items-center justify-center p-4 z-[100] hidden opacity-0 transition-opacity duration-300 ease-in-out">
    
    {{-- Fondo Blur y Oscuro (Controlado por JS) --}}
    <div id="modalBackground"></div>
    
    <div id="modalPanel" class="relative bg-zinc-900 text-white rounded-xl shadow-2xl w-full max-w-lg max-h-[90vh] overflow-hidden z-10 transition-all duration-300 ease-in-out transform scale-95 border border-white/10">
        
        {{-- Botón de Cierre --}}
        <button id="close-modal-btn" class="absolute top-4 right-4 bg-white bg-opacity-10 hover:bg-opacity-20 text-white rounded-full p-2 leading-none text-2xl transition-all duration-200 z-20 w-10 h-10 flex items-center justify-center">
            &times;
        </button>
        
        <div id="piezaModalContent" class="relative max-h-[90vh] overflow-y-auto">
            {{-- Contenido de la pieza inyectado por JS --}}
        </div>
    </div>
    
    {{-- Botón Escanear Otra (Fuera del panel) --}}
    <button id="scan-again-btn" class="absolute bottom-5 bg-yellow-500 text-black font-bold py-3 px-8 rounded-full shadow-lg transform hover:scale-105 transition-all duration-300 z-[110] hidden">
        <i class="fas fa-qrcode mr-2"></i>
        Escanear Otra
    </button>
</div>