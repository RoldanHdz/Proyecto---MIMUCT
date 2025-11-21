/*
 * Lógica COMPARTIDA para el Modal de Galería.
 * Se usa en home.blade.php, eventos.blade.php, etc.
 */
document.addEventListener('DOMContentLoaded', () => {
    const galleryModal = document.getElementById('gallery-modal');
    // Si no hay modal en esta página, no hacer nada.
    if (!galleryModal) return;

    const modalBackdrop = document.getElementById('gallery-modal-backdrop');
    const modalCloseBtn = document.getElementById('modal-close-btn');
    const modalTitle = document.getElementById('modal-title-text');
    const modalFecha = document.getElementById('modal-fecha');
    const modalDesc = document.getElementById('modal-descripcion');
    const modalCarousel = document.getElementById('modal-carousel-content');
    const modalPrevBtn = document.getElementById('modal-carousel-prev');
    const modalNextBtn = document.getElementById('modal-carousel-next');
    const modalCounter = document.getElementById('modal-counter');
    const eventCards = document.querySelectorAll('.event-card-realizado');

    let currentModalIndex = 0;
    let totalModalSlides = 0;
    let imageBaseUrl = window.MIMUCT_CONFIG.storageUrl; // Lee la variable global
    let modalIntervalId = null;

    const updateModalCarousel = () => {
        modalCarousel.style.transform = `translateX(-${currentModalIndex * 100}%)`;
        modalCounter.textContent = `${currentModalIndex + 1} / ${totalModalSlides}`;
    };
    const modalNextSlide = () => {
        currentModalIndex = (currentModalIndex < totalModalSlides - 1) ? currentModalIndex + 1 : 0;
        updateModalCarousel();
    };
    const startModalInterval = () => {
        clearInterval(modalIntervalId);
        modalIntervalId = setInterval(modalNextSlide, 4000);
    };
    const openModal = (e) => {
        const card = e.currentTarget;
        const titulo = card.dataset.titulo;
        const fecha = card.dataset.fecha;
        const descripcion = card.dataset.descripcion;
        const imagenes = JSON.parse(card.dataset.imagenes);

        if (!imagenes || imagenes.length === 0) return;

        modalCarousel.innerHTML = '';
        imagenes.forEach(imgUrl => {
            const slide = document.createElement('div');
            slide.className = 'w-full flex-shrink-0 h-full flex items-center justify-center p-4 bg-black';
            slide.innerHTML = `<img src="${imageBaseUrl}${imgUrl}" alt="Galería ${titulo}" class="max-w-full max-h-full object-contain">`;
            modalCarousel.appendChild(slide);
        });

        modalTitle.textContent = titulo;
        modalFecha.textContent = fecha;
        modalDesc.textContent = descripcion || "El evento no tiene una descripción detallada.";
        currentModalIndex = 0;
        totalModalSlides = imagenes.length;
        updateModalCarousel();
        galleryModal.classList.remove('hidden');
        galleryModal.classList.add('visible');
        startModalInterval();
    };
    const closeModal = () => {
        galleryModal.classList.remove('visible');
        galleryModal.classList.add('hidden');
        modalCarousel.innerHTML = '';
        clearInterval(modalIntervalId);
    };

    eventCards.forEach(card => card.addEventListener('click', openModal));
    modalCloseBtn.addEventListener('click', closeModal);
    modalBackdrop.addEventListener('click', closeModal);
    modalNextBtn.addEventListener('click', () => { modalNextSlide(); startModalInterval(); });
    modalPrevBtn.addEventListener('click', () => { currentModalIndex = (currentModalIndex > 0) ? currentModalIndex - 1 : totalModalSlides - 1; updateModalCarousel(); startModalInterval(); });
});