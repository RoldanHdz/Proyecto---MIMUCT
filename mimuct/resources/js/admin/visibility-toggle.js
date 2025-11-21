/**
 * Lógica de JavaScript COMPARTIDA para el Toggle Switch de Visibilidad.
 * Busca cualquier elemento con la clase '.visibility-toggle' y le añade
 * un event listener para enviar una petición PATCH vía AJAX.
 */
document.addEventListener('DOMContentLoaded', function () {
    const toggles = document.querySelectorAll('.visibility-toggle');

    toggles.forEach(toggle => {
        toggle.addEventListener('change', function () {
            const isVisible = this.checked;
            const url = this.dataset.url; // La URL se obtiene del data-attribute
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            // Deshabilitar el toggle temporalmente
            this.disabled = true;

            fetch(url, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ visible: isVisible })
            })
                .then(response => {
                    if (!response.ok) {
                        // Si falla, revertir el switch
                        this.checked = !isVisible;
                        return response.json().then(err => { throw new Error(err.message || 'Error desconocido') });
                    }
                    return response.json();
                })
                .then(data => {
                    if (!data.success) {
                        this.checked = !isVisible;
                        alert('Error: ' + data.message);
                    }
                    // Si tiene éxito, no hacer nada (se queda 'checked')
                })
                .catch(error => {
                    console.error('Error en la petición:', error);
                    this.checked = !isVisible; // Revertir en caso de error
                    alert('Error al actualizar la visibilidad: ' + error.message);
                })
                .finally(() => {
                    // Volver a habilitar el toggle
                    this.disabled = false;
                });
        });
    });
});
