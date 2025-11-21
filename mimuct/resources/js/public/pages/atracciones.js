/*
 * Lógica de JavaScript para la página de Atracciones (atracciones/index.blade.php)
 * Incluye: Slideshow de fondo y panel de detalles interactivo.
 */
document.addEventListener('DOMContentLoaded', () => {

    // --- Lógica del Slideshow de Fondo ---
    const bgSlides = document.querySelectorAll('.atraccion-background-slide');
    if (bgSlides.length > 1) {
        let currentSlide = 0;
        setInterval(() => {
            // Oculta la diapositiva actual
            bgSlides[currentSlide].classList.remove('opacity-40');
            bgSlides[currentSlide].classList.add('opacity-0');

            // Avanza al siguiente slide
            currentSlide = (currentSlide + 1) % bgSlides.length;

            // Muestra la nueva diapositiva
            bgSlides[currentSlide].classList.remove('opacity-0');
            bgSlides[currentSlide].classList.add('opacity-40');
        }, 5000); // Cambia cada 5 segundos
    }

    // --- Lógica del Panel de Detalles ---
    const grid = document.getElementById('atracciones-grid');
    const cards = Array.from(document.querySelectorAll('.atraccion-card'));
    const detailsContainer = document.getElementById('atraccion-details-container');
    const detailsContent = document.getElementById('atraccion-details-content');
    const closeBtn = document.getElementById('close-details-btn');
    let activeCard = null;

    // Determina el número de columnas de la rejilla según el tamaño de la ventana
    function getCols() {
        const windowWidth = window.innerWidth;
        if (windowWidth >= 1024) return 3; // lg (3 columnas)
        if (windowWidth >= 768) return 3;  // md (3 columnas)
        if (windowWidth >= 640) return 2;  // sm (2 columnas)
        return 1; // default
    }

    cards.forEach((card, index) => {
        card.addEventListener('click', () => {
            const nombre = card.dataset.nombre;
            const descripcion = card.dataset.descripcion;
            const ubicacion = card.dataset.ubicacion;
            const imagen = card.dataset.imagen;

            // Si se hace clic en la tarjeta ya activa, ciérrala
            if (activeCard === card) {
                closeDetails();
                return;
            }

            activeCard = card;

            // Construye el botón de mapa si la ubicación existe
            let mapButton = '';
            // Se verifica que 'ubicacion' no sea null (como valor string o vacío)
            if (ubicacion && ubicacion !== 'null' && ubicacion.trim() !== '') {
                mapButton = `<a href="${ubicacion}" target="_blank"
                                 class="inline-block bg-yellow-500 text-black font-bold py-3 px-8 rounded-full text-lg hover:bg-yellow-400 transition duration-300 shadow-md mt-8">
                                  Ver en Mapa
                                </a>`;
            }

            // Inyectar el HTML en el panel de detalles
            detailsContent.innerHTML = `
                <div class="w-full md:w-2/5 flex-shrink-0">
                    <div class="relative w-full aspect-square rounded-lg shadow-xl overflow-hidden border border-gray-700">
                        <img src="${imagen}" alt="${nombre}" class="absolute inset-0 w-full h-full object-cover">
                    </div>
                </div>
                <div class="w-full md:w-3/5">
                    <h2 class="text-4xl font-bold text-white mb-4 font-display">${nombre}</h2>
                    <p class="text-gray-200 text-2xl leading-relaxed">${descripcion}</p>
                    ${mapButton}
                </div>
            `;

            // Mover el panel de detalles al final de la fila actual de tarjetas
            const cols = getCols();
            const rowIndex = Math.floor(index / cols);
            const lastItemInRowIndex = Math.min((rowIndex + 1) * cols - 1, cards.length - 1);
            const lastItemInRow = cards[lastItemInRowIndex];

            lastItemInRow.after(detailsContainer);

            // Abrir el panel con transición
            detailsContainer.classList.remove('hidden');
            setTimeout(() => {
                detailsContainer.classList.add('visible');
            }, 10);

            // Scroll suave para mostrar el panel
            setTimeout(() => {
                const cardRect = card.getBoundingClientRect();
                const bodyRect = document.body.getBoundingClientRect();
                const offset = cardRect.top - bodyRect.top - 100; // Offset para dejar espacio al header

                window.scrollTo({ top: offset, behavior: 'smooth' });
            }, 300);
        });
    });

    closeBtn.addEventListener('click', closeDetails);

    function closeDetails() {
        detailsContainer.classList.remove('visible');
        activeCard = null;
        setTimeout(() => {
            detailsContainer.classList.add('hidden');
        }, 500);
    }

    // Recalcular la posición del panel si la ventana cambia de tamaño
    window.addEventListener('resize', () => {
        if (activeCard) {
            const cols = getCols();
            const index = cards.indexOf(activeCard);
            const rowIndex = Math.floor(index / cols);
            const lastItemInRowIndex = Math.min((rowIndex + 1) * cols - 1, cards.length - 1);
            const lastItemInRow = cards[lastItemInRowIndex];
            lastItemInRow.after(detailsContainer);
        }
    });
});