/**
 * Lógica de JavaScript COMPARTIDA para Formularios del Admin.
 * Funciona tanto para 'create' (sin datos) como para 'edit' (con datos existentes).
 * 1. Manejo del modal de confirmación de "Volver" (perder datos).
 * 2. Lógica para los componentes <x-admin.file-input> (subida de archivos).
 */
document.addEventListener('DOMContentLoaded', function () {

    // --- 1. Lógica Modal de Confirmación (Para Botón Volver) ---
    const backButton = document.getElementById('back-button');
    const confirmationModal = document.getElementById('confirmation-modal');

    if (confirmationModal) {
        const confirmationModalPanel = document.getElementById('confirmation-modal-panel');
        const cancelBackButton = confirmationModal.querySelector('#cancel-btn');
        const confirmBackButton = confirmationModal.querySelector('#confirm-btn');
        if (backButton) {
            backButton.addEventListener('click', (e) => {
                e.preventDefault();

                // Configurar el modal para "Confirmar Volver"
                confirmationModal.querySelector('#confirmation-modal-title').textContent = 'Confirmar Acción';
                confirmationModal.querySelector('#confirmation-modal-body').textContent = 'Si vuelves ahora, los datos no guardados se perderán. ¿Estás seguro de que quieres continuar?';
                cancelBackButton.textContent = 'Permanecer';
                confirmBackButton.textContent = 'Volver';
                confirmBackButton.classList.remove('bg-indigo-600');
                confirmBackButton.classList.add('bg-red-600');
                confirmBackButton.setAttribute('href', backButton.getAttribute('href'));

                // Mostrar modal
                confirmationModal.classList.remove('hidden');
                confirmationModal.classList.add('flex', 'opacity-100');
                setTimeout(() => {
                    confirmationModalPanel.classList.add('scale-100', 'opacity-100');
                }, 50);
            });
        }

        if (cancelBackButton) {
            cancelBackButton.addEventListener('click', () => {
                // Ocultar modal con transición
                confirmationModalPanel.classList.remove('scale-100', 'opacity-100');
                confirmationModalPanel.classList.add('scale-95', 'opacity-0');
                confirmationModal.classList.remove('opacity-100');
                setTimeout(() => {
                    confirmationModal.classList.add('hidden');
                    confirmationModal.classList.remove('flex');
                }, 300);
            });
        }

        // Cerrar al hacer clic fuera del panel
        confirmationModal.addEventListener('click', (e) => {
            if (e.target === confirmationModal && cancelBackButton) {
                cancelBackButton.click();
            }
        });
    }

    /**
     * (Función Global) Abre el modal de confirmación para mostrar un error de validación.
     */
    window.openErrorModal = function (title, body, routeBack) {
        if (!confirmationModal) return;

        // Re-seleccionar los elementos del modal en este contexto
        const confirmationModalPanel = document.getElementById('confirmation-modal-panel');
        const modalTitle = confirmationModal.querySelector(`#confirmation-modal-title`);
        const modalBody = confirmationModal.querySelector(`#confirmation-modal-body`);
        const confirmBtn = confirmationModal.querySelector(`#confirm-btn`);
        const cancelBtn = confirmationModal.querySelector(`#cancel-btn`);

        modalTitle.textContent = title;
        modalBody.textContent = body;

        // El botón 'cancelar' se convierte en el botón 'Cerrar'
        cancelBtn.textContent = 'Cerrar';
        cancelBtn.classList.remove('bg-red-600');

        // El botón de confirmar se convierte en 'Volver al listado'
        confirmBtn.textContent = 'Volver al listado';
        confirmBtn.setAttribute('href', routeBack);
        confirmBtn.classList.remove('bg-red-600');
        confirmBtn.classList.add('bg-indigo-600');

        // Mostrar el modal
        confirmationModal.classList.remove('hidden');
        confirmationModal.classList.add('flex', 'opacity-100');
        setTimeout(() => {
            confirmationModalPanel.classList.add('scale-100', 'opacity-100');
        }, 50);
    }

    // --- 2. Lógica para Cajas de Subida de Archivos (<x-admin.file-input>) ---

    /**
     * Valida si el tipo de archivo está permitido.
     */
    function isFileTypeAllowed(fileType, allowedTypes) {
        if (allowedTypes.length === 0 || (allowedTypes.length === 1 && allowedTypes[0] === '')) {
            return true;
        }
        for (const type of allowedTypes) {
            if (type === fileType) return true; // Match exacto
            if (type.endsWith('/*')) { // Match comodín
                const baseType = type.slice(0, -2);
                if (fileType.startsWith(baseType + '/')) return true;
            }
        }
        return false;
    }

    /**
     * Convierte un string de tamaño (ej. "50MB") a bytes.
     */
    function parseSizeToBytes(sizeStr) {
        const units = { 'KB': 1024, 'MB': 1024 * 1024, 'GB': 1024 * 1024 * 1024 };
        const match = sizeStr.match(/^(\d+)([KMG]B)$/i);
        if (match) {
            const value = parseFloat(match[1]);
            const unit = match[2].toUpperCase();
            return value * units[unit];
        }
        return 50 * 1024 * 1024; // Default a 50MB
    }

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

        // Configuración de validación
        const maxSizeText = input.dataset.maxSize || '50MB';
        const maxSizeBytes = parseSizeToBytes(maxSizeText);
        const allowedTypes = input.accept.split(',').map(t => t.trim());

        /**
         * Actualiza la UI de la caja de subida (placeholder, preview, botón).
         */
        function updateBoxState(hasFile, fileName = '') {
            if (placeholder) placeholder.classList.toggle('hidden', hasFile);
            if (preview) preview.classList.toggle('hidden', !hasFile);
            if (filenameDisplay) filenameDisplay.classList.toggle('hidden', !hasFile);

            if (hasFile) {
                if (filenameDisplay) filenameDisplay.textContent = fileName;
                if (actionBtn) {
                    actionBtn.textContent = 'Cambiar';
                    actionBtn.classList.remove('load', 'bg-blue-500', 'hover:bg-blue-600');
                    actionBtn.classList.add('change', 'bg-gray-500', 'hover:bg-gray-600');
                }
            } else {
                if (filenameDisplay) filenameDisplay.textContent = '';
                if (actionBtn) {
                    actionBtn.textContent = 'Cargar';
                    actionBtn.classList.remove('change', 'bg-gray-500', 'hover:bg-gray-600');
                    actionBtn.classList.add('load', 'bg-blue-500', 'hover:bg-blue-600');
                }
                if (preview && preview.tagName === 'IMG') preview.src = '#'; // Reset imagen
            }
        }

        // --- Event Listeners ---
        if (box && input) {
            box.addEventListener('click', (e) => {
                if (e.target !== actionBtn) input.click();
            });
        }
        if (actionBtn && input) {
            actionBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                input.click();
            });
        }

        if (input) {
            // Manejar la selección de archivo
            input.addEventListener('change', function (event) {
                const file = event.target.files[0];
                if (errorMsg) errorMsg.textContent = '';

                if (file) {
                    // Validación de Formato (CORREGIDA)
                    if (!isFileTypeAllowed(file.type, allowedTypes)) {
                        if (errorMsg) errorMsg.textContent = 'Formato no permitido.';
                        input.value = '';
                        updateBoxState(false);
                        return;
                    }

                    // Validación de Tamaño (50MB)
                    if (file.size > maxSizeBytes) {
                        if (errorMsg) errorMsg.textContent = `Excede el límite de ${maxSizeText}.`;
                        input.value = '';
                        updateBoxState(false);
                        return;
                    }

                    updateBoxState(true, file.name);

                    if (preview && preview.tagName === 'IMG' && file.type.startsWith('image/')) {
                        const reader = new FileReader();
                        reader.onload = (e) => preview.src = e.target.result;
                        reader.readAsDataURL(file);
                    }
                } else {
                    // Lógica de EDITAR: Si el usuario cancela, revertir al estado existente.
                    if (existingUrl) {
                        updateBoxState(true, existingName); // Revertir a existente
                        if (preview && preview.tagName === 'IMG') preview.src = existingUrl;
                    } else {
                        updateBoxState(false); // Comportamiento de create
                    }
                }
            });
        }

        // Lógica de EDITAR: Si el navegador recuerda un archivo (por error de validación),
        // disparamos 'change' para mostrar la vista previa del *nuevo* archivo seleccionado.
        if (input && input.files.length > 0) {
            input.dispatchEvent(new Event('change'));
        }
    });
});