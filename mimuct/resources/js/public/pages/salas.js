/*
 * Lógica Específica para la página de Salas (salas/index.blade.php)
 * - Controla el slideshow del fondo de la página, alternando entre las imágenes de las salas.
 */
document.addEventListener('DOMContentLoaded', () => {
    const slides = document.querySelectorAll('.sala-background-slide');
    // Solo ejecutamos el slideshow si hay más de 1 sala con imagen
    if (slides.length > 1) {
        let currentSlide = 0;
        setInterval(() => {
            // Oculta la sala actual
            slides[currentSlide].classList.remove('opacity-40');
            slides[currentSlide].classList.add('opacity-0');

            // Avanza al siguiente slide
            currentSlide = (currentSlide + 1) % slides.length;

            // Muestra la nueva sala
            slides[currentSlide].classList.remove('opacity-0');
            slides[currentSlide].classList.add('opacity-40');
        }, 5000); // 5 segundos por imagen
    }
});