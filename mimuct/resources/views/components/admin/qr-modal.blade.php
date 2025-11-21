
<div id="qrModal" class="modal">
    <div class="modal-content">
        <span class="close-button" onclick="closeQrModal()">&times;</span>
        <h3 id="qr-modal-title" style="color: black; margin-top: 0; font-size: 1.5rem; font-weight: 600;"></h3>
        <div id="qr-container">
            {{-- Contenido se llenará con JavaScript --}}
        </div>
        <button id="download-qr-btn" class="inline-flex justify-center items-center py-2 px-4 mt-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition">
            Descargar como PNG
        </button>
    </div>
</div>