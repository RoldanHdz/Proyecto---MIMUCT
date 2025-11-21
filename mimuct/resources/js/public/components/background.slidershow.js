/*
 * Lógica COMPARTIDA para el Slideshow de Fondo (Visible en todas las páginas públicas)
 * Espera elementos con la clase '.background-slide-item'
 * y alterna su opacidad.
 */
document.addEventListener('DOMContentLoaded', () => {
    // Buscar cualquier elemento con la clase genérica para slideshows
    const slides = document.querySelectorAll('.background-slide-item');

    // El slideshow solo tiene sentido si hay más de una imagen para alternar
    if (slides.length > 1) {
        let currentSlide = 0;

        // Asegurar que solo la primera imagen sea visible al inicio (si no lo hace Blade)
        slides.forEach((slide, index) => {
            slide.style.opacity = index === 0 ? 0.4 : 0;
        });

        setInterval(() => {
            // Oculta la slide actual
            slides[currentSlide].classList.remove('opacity-40');
            slides[currentSlide].classList.add('opacity-0');

            // Avanza al siguiente slide (ciclo)
            currentSlide = (currentSlide + 1) % slides.length;

            // Muestra la nueva slide
            slides[currentSlide].classList.remove('opacity-0');
            slides[currentSlide].classList.add('opacity-40');
        }, 5000); // Cambia cada 5 segundos
    }
});