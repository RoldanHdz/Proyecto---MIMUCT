/**
 * Lógica Específica para la página de Creación/Edición de Salas.
 * Maneja dos cajas de subida de archivos con reglas de validación distintas
 * (una para Imagen, una para Video).
 */
document.addEventListener('DOMContentLoaded', function () {


    // Listas de tipos de archivo permitidos
    const allowedImageTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/svg+xml', 'image/webp'];
    const allowedVideoTypes = ['video/mp4', 'video/quicktime', 'video/ogg'];

    // LÍMITES DE TAMAÑO
    const maxImageSize = 50 * 1024 * 1024; // 50MB
    const maxVideoSize = 100 * 1024 * 1024; // 100MB

    document.querySelectorAll('.file-upload-box').forEach(box => {
        const input = box.querySelector('.file-input');
        if (!input) return;

        const preview = document.getElementById(input.dataset.preview);
        const placeholder = document.getElementById(input.dataset.placeholder);
        const actionBtn = document.getElementById(input.dataset.actionBtn);
        const errorMsg = document.getElementById(input.dataset.error);
        const filenameDisplay = document.getElementById(input.dataset.filename);

        // Lógica de EDITAR: Capturar los datos existentes al inicio
        const existingUrl = input.dataset.existingUrl || null;
        const existingName = input.dataset.existingName || '';

        /**
         * Actualiza la UI de la caja de subida (placeholder, preview, botón).
         */
        function updateBoxState(hasFile, fileName = '') {
            placeholder.classList.toggle('hidden', hasFile);
            preview.classList.toggle('hidden', !hasFile);
            filenameDisplay.classList.toggle('hidden', !hasFile);
            actionBtn.classList.toggle('hidden', false);

            if (hasFile) {
                filenameDisplay.textContent = fileName;
                actionBtn.textContent = 'Cambiar';
                actionBtn.classList.remove('load', 'bg-blue-500', 'hover:bg-blue-600');
                actionBtn.classList.add('change', 'bg-gray-500', 'hover:bg-gray-600');
            } else {
                filenameDisplay.textContent = '';
                actionBtn.textContent = 'Cargar';
                actionBtn.classList.remove('change', 'bg-gray-500', 'hover:bg-gray-600');
                actionBtn.classList.add('load', 'bg-blue-500', 'hover:bg-blue-600');
                preview.src = '#';
                if (preview.tagName === 'VIDEO') URL.revokeObjectURL(preview.src);
            }
        }

        // --- Event Listeners ---
        box.addEventListener('click', () => input.click());
        actionBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            input.click();
        });

        input.addEventListener('change', function (event) {
            const file = event.target.files[0];
            errorMsg.textContent = '';

            if (file) {
                let allowedTypes, maxSize, sizeText;
                let fieldName = input.id;

                // Aplicar reglas basadas en el ID del input
                if (fieldName === 'imagen') {
                    allowedTypes = allowedImageTypes;
                    maxSize = maxImageSize;
                    sizeText = "50MB";
                } else if (fieldName === 'video') {
                    allowedTypes = allowedVideoTypes;
                    maxSize = maxVideoSize;
                    sizeText = "100MB";
                }

                // Validar
                if (!allowedTypes.includes(file.type)) {
                    errorMsg.textContent = 'Formato no permitido.'; input.value = ''; updateBoxState(false); return;
                }
                if (file.size > maxSize) {
                    errorMsg.textContent = `Excede ${sizeText}.`; input.value = ''; updateBoxState(false); return;
                }

                updateBoxState(true, file.name);

                // Mostrar vista previa
                if (preview.tagName === 'IMG') {
                    const reader = new FileReader();
                    reader.onload = (e) => preview.src = e.target.result;
                    reader.readAsDataURL(file);
                } else if (preview.tagName === 'VIDEO') {
                    preview.src = URL.createObjectURL(file);
                }
            } else {
                // Lógica de EDITAR: Si el usuario cancela, revertir al estado existente.
                if (existingUrl) {
                    updateBoxState(true, existingName); // Revertir a existente
                    if (preview.tagName === 'IMG' || preview.tagName === 'VIDEO') preview.src = existingUrl;
                } else {
                    updateBoxState(false); // Comportamiento de create
                }
            }
        });

        // Estado inicial (para 'edit' o si hay un error de validación)
        if (existingUrl) {
            updateBoxState(true, existingName);
        } else if (input.files.length > 0) {
            input.dispatchEvent(new Event('change'));
        } else {
            updateBoxState(false);
        }
    });
});