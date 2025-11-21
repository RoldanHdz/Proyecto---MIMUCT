/**
 * Lógica Específica para la página de Creación/Edición de Eventos.
 * Muestra/Oculta los campos de 'Flyer' o 'Galería'
 * según el estado seleccionado (Pendiente o Realizado).
 */
document.addEventListener('DOMContentLoaded', function () {

    // IDs de los elementos
    const estadoSelect = document.getElementById('estado'); // ID del dropdown
    const flyerField = document.getElementById('flyer-field'); // Contenedor del file input
    const imagenesInfoField = document.getElementById('imagenes-field-info'); // Contenedor del info box

    function toggleFields() {
        // Asegurarse de que todos los elementos existan antes de actuar
        if (!estadoSelect || !flyerField || !imagenesInfoField) {
            return;
        }

        // Lógica para mostrar/ocultar
        if (estadoSelect.value === 'pendiente') {
            flyerField.style.display = 'block';
            imagenesInfoField.style.display = 'none';
        } else if (estadoSelect.value === 'realizado') {
            flyerField.style.display = 'none';
            imagenesInfoField.style.display = 'block';
        }
    }

    // Añadir el listener al dropdown
    if (estadoSelect) {
        estadoSelect.addEventListener('change', toggleFields);
    }

    // Ejecutar al cargar la página para establecer el estado inicial correcto
    toggleFields();
});