/**
 * Lógica para el Footer Acordeón en Móviles.
 */
document.addEventListener('DOMContentLoaded', () => {
    const toggles = document.querySelectorAll('.footer-accordion-toggle');

    toggles.forEach(toggle => {
        toggle.addEventListener('click', () => {
            // Solo ejecutar en móvil (si el botón es visible/interactivo)

            const contentId = toggle.dataset.target;
            const content = document.getElementById(contentId);
            const icon = toggle.querySelector('.footer-icon');

            if (content) {
                // Alternar visibilidad
                content.classList.toggle('hidden');

                // Rotar icono
                if (icon) {
                    icon.classList.toggle('rotate-180');
                }
            }
        });
    });
});