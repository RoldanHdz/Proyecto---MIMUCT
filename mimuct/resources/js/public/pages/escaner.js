/*
 * Lógica del Escáner QR para escaner.blade.php
 * Utiliza html5-qrcode para el reconocimiento y la API para la búsqueda de piezas.
 */
document.addEventListener('DOMContentLoaded', function () {

    // --- Referencias ---
    const welcomeContainer = document.getElementById('welcome-container');
    const scannerContainer = document.getElementById('scanner-container');
    const modal = document.getElementById('piezaModal');
    const modalPanel = document.getElementById('modalPanel');
    const modalBackground = document.getElementById('modalBackground');
    const piezaModalContent = document.getElementById('piezaModalContent');
    const startScanBtn = document.getElementById('start-scan-btn');
    const cancelScanBtn = document.getElementById('cancel-scan-btn');
    const closeModalBtn = document.getElementById('close-modal-btn');
    const scanAgainBtn = document.getElementById('scan-again-btn');

    // Inicialización del escáner y configuración
    const html5QrCode = new Html5Qrcode("qr-reader", { formatsToSupport: [Html5QrcodeSupportedFormats.QR_CODE] });
    const config = { fps: 10, qrbox: { width: 250, height: 250 } };
    let isScanning = false;

    // OBTENER URL BASE DE STORAGE DE LA VARIABLE GLOBAL
    const storageBaseUrl = window.MIMUCT_CONFIG.storageUrl;

    // --- MANEJO DE ESTADOS ---

    // Muestra la pantalla inicial (Bienvenida)
    function showWelcomeScreen() {
        welcomeContainer.classList.remove('hidden', 'opacity-0');
        welcomeContainer.classList.add('fade-in');

        scannerContainer.classList.add('opacity-0');
        setTimeout(() => scannerContainer.classList.add('hidden'), 500);

        modal.classList.add('opacity-0');
        setTimeout(() => modal.classList.add('hidden'), 500);

        scanAgainBtn.classList.add('hidden');
        stopQrScanner();
    }

    // Muestra la pantalla del Escáner
    function showScannerScreen() {
        welcomeContainer.classList.add('opacity-0');
        setTimeout(() => welcomeContainer.classList.add('hidden'), 500);

        scannerContainer.classList.remove('hidden');
        setTimeout(() => {
            scannerContainer.classList.remove('opacity-0');
            startQrScanner();
        }, 100);
    }

    // Muestra el Modal de Resultados
    function showModalScreen(piezaData) {
        stopQrScanner();

        scannerContainer.classList.add('opacity-0');
        setTimeout(() => scannerContainer.classList.add('hidden'), 500);

        // Configura el fondo con la imagen de la pieza (si existe)
        modalBackground.style.backgroundImage = piezaData.imagen_url ? `url(${storageBaseUrl}${piezaData.imagen_url})` : 'none';

        displayPiezaInfo(piezaData); // Inyecta el contenido

        // Muestra el modal
        modal.classList.remove('hidden', 'opacity-0');
        setTimeout(() => {
            modal.classList.remove('opacity-0');
            modalPanel.classList.remove('scale-95');

            // Re-ejecuta animaciones de contenido
            Array.from(piezaModalContent.querySelectorAll('.animate-on-load')).forEach((el, index) => {
                el.style.opacity = '0';
                el.classList.add('fade-in-up');
                el.style.animationDelay = `${index * 100 + 200}ms`;
            });

            // Muestra el botón 'Escanear Otra' con pulso
            scanAgainBtn.classList.remove('hidden');
            scanAgainBtn.classList.add('animate-pulse-once');
            scanAgainBtn.addEventListener('animationend', () => {
                scanAgainBtn.classList.remove('animate-pulse-once');
            }, { once: true });
        }, 50);
    }

    // Cierra el Modal
    function closeModal() {
        // Animación de salida
        modalPanel.classList.add('slide-out-down');
        modalBackground.style.filter = 'blur(0px) brightness(1) scale(1)';
        scanAgainBtn.classList.add('hidden');

        setTimeout(() => {
            modal.classList.add('hidden', 'opacity-0');
            modalPanel.classList.remove('slide-out-down');
            modalPanel.classList.add('scale-95');
            modalBackground.style.backgroundImage = 'none';
            showWelcomeScreen(); // Regresar a la pantalla inicial
        }, 600);
    }

    // --- LÓGICA DEL ESCÁNER Y BÚSQUEDA ---

    function startQrScanner() {
        if (isScanning) return;
        html5QrCode.start({ facingMode: "environment" }, config, onScanSuccess, onScanFailure)
            .then(() => { isScanning = true; })
            .catch(err => {
                alert("No se pudo iniciar la cámara. Por favor, otorga los permisos.");
                showWelcomeScreen();
            });
    }

    function stopQrScanner() {
        if (isScanning) {
            html5QrCode.stop()
                .then(() => { isScanning = false; })
                .catch(err => console.warn("La cámara ya estaba detenida."));
        }
    }

    function onScanSuccess(decodedText, decodedResult) {
        stopQrScanner();
        // Intentar extraer el N° de inventario de una URL, si es un enlace completo
        const match = decodedText.match(/pieza\/([\w-]+)/);
        let numeroInventario = (match && match[1]) ? match[1] : decodedText;

        // Llamada a la API para obtener los datos
        fetch(`/api/pieza/${numeroInventario}`)
            .then(response => response.ok ? response.json() : Promise.reject(`Pieza no encontrada (Error ${response.status})`))
            .then(data => showModalScreen(data))
            .catch(error => {
                console.error('Error:', error);
                alert('Código QR no válido o pieza no encontrada.');
                showWelcomeScreen();
            });
    }

    function onScanFailure(error) { /* Silencio, el escáner fallará continuamente hasta que encuentre algo */ }

    // --- FUNCIÓN UTILITARIA (YouTube) ---
    function getYoutubeVideoId(url) {
        if (!url) return null;
        const regExp = /^.*(youtu.be\/|v\/|u\/\w\/|embed\/|watch\?v=|\&v=)([^#\&\?]*).*/;
        const match = url.match(regExp);
        return (match && match[2].length === 11) ? match[2] : null;
    }

    // --- FUNCIÓN PRINCIPAL DE INYECCIÓN DE CONTENIDO ---
    function displayPiezaInfo(pieza) {
        let videoEmbed = '';
        const videoId = getYoutubeVideoId(pieza.video_url);

        if (videoId) {
            videoEmbed = `<div class="mt-8 pt-6 border-t border-white/10 animate-on-load">
                            <h3 class="text-2xl font-bold text-white mb-4 font-display text-center">¡Conoce más!</h3>
                            <div class="video-responsive rounded-lg overflow-hidden shadow-xl border border-white/10">
                                <iframe src="https://www.youtube.com/embed/${videoId}?autoplay=0&rel=0" 
                                        title="Video de la pieza" frameborder="0" 
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                        allowfullscreen>
                                </iframe>
                            </div>
                         </div>`;
        }

        // PLANTILLA HTML FINAL
        piezaModalContent.innerHTML = `
            <div class="w-full">
                <div class="w-full bg-black rounded-t-xl animate-on-load">
                    <img src="${pieza.imagen_url ? `${storageBaseUrl}/${pieza.imagen_url}` : 'https://placehold.co/400x300/333/FFF?text=Sin+Imagen'}" alt="${pieza.nombre}" 
                         class="w-full max-h-96 object-contain rounded-t-xl mx-auto">
                </div>
                
                <div class="p-6 md:p-8">
                
                    <h2 class="text-4xl md:text-5xl font-bold text-white text-center mb-4 font-display animate-on-load">${pieza.nombre}</h2>
                    
                    <div class="flex flex-wrap justify-center gap-3 mb-6 animate-on-load">
                        
                        <span class="bg-yellow-500 text-black text-base font-bold px-4 py-1 rounded-full shadow-md">
                            ${pieza.sala ? pieza.sala.nombre : 'N/A'}
                        </span>
                    </div>

                    <hr class="border-white/10 my-6 animate-on-load">
                    
                    <div class="prose prose-2xl prose-invert text-gray-200 max-w-none leading-relaxed animate-on-load">
                        <p>${pieza.descripcion ? pieza.descripcion.replace(/\n/g, '</p><p>') : 'No hay una descripción detallada para esta pieza.'}</p>
                    </div>
                    
                    ${videoEmbed}
                </div>
            </div>
        `;
    }

    // --- LÓGICA DE BOTONES Y LISTENERS ---
    startScanBtn.addEventListener('click', showScannerScreen);
    cancelScanBtn.addEventListener('click', showWelcomeScreen);
    closeModalBtn.addEventListener('click', closeModal);
    scanAgainBtn.addEventListener('click', closeModal);

    // Iniciar en la pantalla de bienvenida
    showWelcomeScreen();
});