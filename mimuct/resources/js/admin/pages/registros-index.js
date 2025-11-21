/**
 * Lógica Específica para la página de Registros (registros/index.blade.php)
 * - Inicializa flatpickr (calendario).
 * - Maneja el panel de filtro colapsable.
 */
document.addEventListener('DOMContentLoaded', function () {

    // --- Lógica del Panel de Filtro Colapsable ---
    const filterPanel = document.getElementById('filter-panel');
    const filterHeader = document.getElementById('toggle-filter-btn');
    const filterIcon = filterHeader ? filterHeader.querySelector('.filter-toggle-icon') : null;

    if (filterHeader && filterPanel) {
        // 1. Evento Click para Ocultar/Mostrar
        filterHeader.addEventListener('click', () => {
            filterPanel.classList.toggle('open');

            if (filterIcon) {
                filterIcon.classList.toggle('rotate-180');
            }

            // Guardar estado en localStorage
            localStorage.setItem('filterPanelOpen', filterPanel.classList.contains('open'));
        });

        // 2. Comprobar si debe estar abierto al cargar la página
        if (filterPanel.dataset.hasFilters === 'true' || localStorage.getItem('filterPanelOpen') === 'true') {
            filterPanel.classList.add('open');
            if (filterIcon) {
                filterIcon.classList.add('rotate-180');
            }
        }
    }

    // --- Lógica de flatpickr (Calendario) ---
    if (typeof flatpickr !== 'undefined') {
        flatpickr("#date_range", {
            mode: "range",
            dateFormat: "Y-m-d",
            locale: "es",
        });
    }
});