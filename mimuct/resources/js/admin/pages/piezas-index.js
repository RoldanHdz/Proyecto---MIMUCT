/**
 * Lógica Específica para la página de Piezas (piezas/index.blade.php)
 * - Controla el modal de visualización y descarga del Código QR.
 */


(function () {

    const qrModal = document.getElementById('qrModal');
    const qrContainer = document.getElementById('qr-container');
    const qrModalTitle = document.getElementById('qr-modal-title');
    const downloadBtn = document.getElementById('download-qr-btn');
    let currentInventario = '';

    /**
     * Muestra el modal del QR con la imagen y el título correctos.
     * @param {string} qrUrl - La URL de la imagen del QR.
     * @param {string} inventario - El N° de inventario (para el nombre del archivo).
     * @param {string} nombre - El nombre de la pieza (para el título del modal).
     */
    window.showQrModal = function (qrUrl, inventario, nombre) {
        currentInventario = inventario;
        qrModalTitle.textContent = nombre;
        qrContainer.innerHTML = `
            <div id="qr-to-capture" style="background-color: white; padding: 20px;">
                <img src="${qrUrl}" alt="Código QR" style="width: 100%; height: auto;">
                <p style="font-size: 1.2rem; font-weight: bold; color: black; margin-top: 15px; margin-bottom: 0;">
                    ${inventario}
                </p>
            </div>
        `;
        qrModal.style.display = 'flex';
    }

    /**
     * Cierra el modal del QR.
     */
    window.closeQrModal = function () {
        qrModal.style.display = 'none';
    }

    // Listener para el botón de descarga
    if (downloadBtn) {
        downloadBtn.addEventListener('click', function () {
            const captureElement = document.getElementById('qr-to-capture');
            if (html2canvas && captureElement) {
                html2canvas(captureElement).then(canvas => {
                    const link = document.createElement('a');
                    link.download = `qr-${currentInventario}.png`;
                    link.href = canvas.toDataURL('image/png');
                    link.click();
                });
            }
        });
    }

    // Listener para cerrar el modal al hacer clic fuera
    window.addEventListener('click', function (event) {
        if (event.target == qrModal) {
            closeQrModal();
        }
    });

})();