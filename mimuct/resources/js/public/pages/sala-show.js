/*
 * Lógica Específica para la página de Detalle de Sala (salas/show.blade.php)
 * - Controla el slideshow del fondo (piezas de la sala).
 * - Controla el scroll suave del menú lateral.
 */
document.addEventListener('DOMContentLoaded', () => {

    // --- Script de Slideshow de Fondo (Piezas de la Sala) ---
    const slides = document.querySelectorAll('.home-background-slide');

    // El script del fondo solo se activa si hay más de una imagen de pieza
    if (slides.length > 1) {
        let currentSlide = 0;
        setInterval(() => {
            // Oculta la slide actual
            slides[currentSlide].classList.remove('opacity-40');
            slides[currentSlide].classList.add('opacity-0');

            // Avanza al siguiente slide
            currentSlide = (currentSlide + 1) % slides.length;

            // Muestra la nueva slide
            slides[currentSlide].classList.remove('opacity-0');
            slides[currentSlide].classList.add('opacity-40');
        }, 7000); // Cambia cada 7 segundos
    }

    // --- Lógica de Scroll Suave (para el menú lateral) ---
    document.querySelectorAll('aside a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const targetElement = document.querySelector(this.getAttribute('href'));
            if (targetElement) {
                // Usa la función nativa con el comportamiento suave
                targetElement.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });
});