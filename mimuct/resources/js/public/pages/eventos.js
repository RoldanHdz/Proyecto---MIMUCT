/*
 * Lógica Específica para la página de Eventos (eventos/index.blade.php)
 * - Controla el slideshow del fondo de la página.
 */
document.addEventListener('DOMContentLoaded', () => {
    const slides = document.querySelectorAll('.event-background-slide');
    if (slides.length > 1) {
        let currentSlide = 0;
        setInterval(() => {
            slides[currentSlide].classList.remove('opacity-40');
            slides[currentSlide].classList.add('opacity-0');
            currentSlide = (currentSlide + 1) % slides.length;
            slides[currentSlide].classList.remove('opacity-0');
            slides[currentSlide].classList.add('opacity-40');
        }, 5000); // 5 segundos por imagen
    }
});