/*
 * Lógica de JavaScript para la página de inicio (home.blade.php)
 * Compilado por Vite.
 */
document.addEventListener('DOMContentLoaded', () => {

    // --- Lógica de Scroll Suave (para anclas #) ---
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const targetElement = document.querySelector(this.getAttribute('href'));
            if (targetElement) {
                targetElement.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });

    // --- Lógica del Carrusel Hero ---
    const carousel = document.getElementById('hero-carousel');
    if (carousel) {
        const prevBtn = document.getElementById('carousel-prev');
        const nextBtn = document.getElementById('carousel-next');
        const dots = document.querySelectorAll('.carousel-dot');
        const slides = carousel.children;
        let currentIndex = 0;
        const totalSlides = slides.length;
        let intervalId = null;

        const updateCarousel = (transition = true) => {
            if (!transition) { carousel.classList.remove('duration-700'); }
            else { carousel.classList.add('duration-700'); }
            carousel.style.transform = `translateX(-${currentIndex * 100}%)`;
            dots.forEach((dot, index) => {
                dot.classList.toggle('bg-opacity-100', index === currentIndex);
                dot.classList.toggle('bg-black', index === currentIndex);
                dot.classList.toggle('bg-white', index !== currentIndex);
                dot.classList.toggle('bg-opacity-50', index !== currentIndex);
            });
        };
        const goToSlide = (index) => { currentIndex = index; updateCarousel(); };
        const nextSlide = () => { currentIndex = (currentIndex < totalSlides - 1) ? currentIndex + 1 : 0; updateCarousel(); };

        if (prevBtn) { prevBtn.addEventListener('click', () => { goToSlide((currentIndex > 0) ? currentIndex - 1 : totalSlides - 1); }); }
        if (nextBtn) { nextBtn.addEventListener('click', () => { nextSlide(); }); }

        dots.forEach(dot => { dot.addEventListener('click', (e) => { goToSlide(parseInt(e.target.dataset.slide)); }); });

        const startInterval = () => { clearInterval(intervalId); intervalId = setInterval(nextSlide, 5000); };

        updateCarousel(false);
        startInterval();
    }

    // --- Lógica de Navegación Oculta al hacer Scroll ---
    const nav = document.getElementById('main-nav');
    const hero = document.getElementById('hero-section');
    if (nav && hero) {
        const triggerPoint = hero.offsetHeight / 2;

        const checkScroll = () => {
            if (window.scrollY > triggerPoint) {
                nav.classList.remove('opacity-0', '-translate-y-full', 'pointer-events-none');
                nav.classList.add('opacity-100', 'translate-y-0');
            } else {
                nav.classList.add('opacity-0', '-translate-y-full', 'pointer-events-none');
                nav.classList.remove('opacity-100', 'translate-y-0');
            }
        };
        nav.classList.add('opacity-0', '-translate-y-full', 'pointer-events-none');
        window.addEventListener('scroll', checkScroll);
    }

    // --- Script de Slideshow de Fondo (Global de la Home) ---
    const slides = document.querySelectorAll('.home-background-slide');
    if (slides.length > 1) {
        let currentSlide = 0;
        setInterval(() => {
            slides[currentSlide].classList.remove('opacity-25');
            slides[currentSlide].classList.add('opacity-0');
            currentSlide = (currentSlide + 1) % slides.length;
            slides[currentSlide].classList.remove('opacity-0');
            slides[currentSlide].classList.add('opacity-25');
        }, 7000);
    }

    // --- Script de Hover para Secciones (Fondo) ---
    const setupHoverBackground = (triggerElementsSelector, bgElementId) => {
        const bgElement = document.getElementById(bgElementId);
        const triggerElements = document.querySelectorAll(triggerElementsSelector);

        if (bgElement && triggerElements.length > 0) {
            triggerElements.forEach(trigger => {
                trigger.addEventListener('mouseenter', () => {
                    const imgUrl = trigger.dataset.bgImage;
                    if (imgUrl) {
                        bgElement.style.backgroundImage = `url(${imgUrl})`;
                        bgElement.style.opacity = 1;
                    }
                });
                trigger.addEventListener('mouseleave', () => {
                    bgElement.style.opacity = 0;
                });
            });

            const sectionElement = document.getElementById(bgElementId.replace('-bg', ''));
            if (sectionElement) {
                sectionElement.addEventListener('mouseleave', () => {
                    bgElement.style.opacity = 0;
                });
            }
        }
    };
    setupHoverBackground('#sobre-image-trigger', 'sobre-bg');
    setupHoverBackground('.sala-card', 'salas-bg');
    setupHoverBackground('.event-card', 'eventos-bg');
    setupHoverBackground('.event-card-realizado', 'eventos-realizados-bg');

    // --- Lógica del Modal de Galería ---
    const galleryModal = document.getElementById('gallery-modal');
    if (galleryModal) {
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
        // Obtenemos la URL base desde el objeto 'window' definido en Blade
        let imageBaseUrl = window.MIMUCT_CONFIG.storageUrl;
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

        modalNextBtn.addEventListener('click', () => {
            modalNextSlide();
            startModalInterval();
        });
        modalPrevBtn.addEventListener('click', () => {
            currentModalIndex = (currentModalIndex > 0) ? currentModalIndex - 1 : totalModalSlides - 1;
            updateModalCarousel();
            startModalInterval();
        });
    }
});