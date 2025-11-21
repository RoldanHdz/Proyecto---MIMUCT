/**
 * Lógica de JavaScript para el componente de subida de MÚLTIPLES archivos
 * (usado en la galería de Eventos Edit).
 */
document.addEventListener('DOMContentLoaded', function () {

    const galeriaBox = document.querySelector('.multi-file-upload-box');
    if (!galeriaBox) return;

    const input = galeriaBox.querySelector('.file-input-multi');
    const previewContainer = document.getElementById(input.dataset.previewContainer);
    const placeholder = document.getElementById(input.dataset.placeholder);
    const actionBtn = document.getElementById(input.dataset.actionBtn);
    const errorMsg = document.getElementById(input.dataset.error);
    const filenameDisplay = document.getElementById(input.dataset.filename);

    // Configuración de validación
    const allowedImageTypes = input.accept.split(',').map(t => t.trim());
    const maxImageSize = 50 * 1024 * 1024; // 50MB

    /**
     * Valida si el tipo de archivo está permitido.
     */
    function isFileTypeAllowed(fileType, allowedTypes) {
        if (allowedTypes.length === 0 || (allowedTypes.length === 1 && allowedTypes[0] === '')) return true;
        for (const type of allowedTypes) {
            if (type === fileType) return true;
            if (type.endsWith('/*')) {
                const baseType = type.slice(0, -2);
                if (fileType.startsWith(baseType + '/')) return true;
            }
        }
        return false;
    }

    /**
     * Actualiza la UI de la caja de subida múltiple.
     */
    function updateGaleriaBoxState(fileCount) {
        const hasFiles = fileCount > 0;
        placeholder.classList.toggle('hidden', hasFiles);
        previewContainer.classList.toggle('hidden', !hasFiles);
        filenameDisplay.classList.toggle('hidden', !hasFiles);

        if (hasFiles) {
            filenameDisplay.textContent = `${fileCount} ${fileCount === 1 ? 'archivo seleccionado' : 'archivos seleccionados'}`;
            actionBtn.textContent = 'Cambiar Selección';
            actionBtn.classList.remove('load', 'bg-blue-500', 'hover:bg-blue-600');
            actionBtn.classList.add('change', 'bg-gray-500', 'hover:bg-gray-600');
        } else {
            filenameDisplay.textContent = '';
            actionBtn.textContent = 'Cargar Imágenes';
            actionBtn.classList.remove('change', 'bg-gray-500', 'hover:bg-gray-600');
            actionBtn.classList.add('load', 'bg-blue-500', 'hover:bg-blue-600');
        }
    }

    // --- Event Listeners ---
    galeriaBox.addEventListener('click', () => input.click());
    actionBtn.addEventListener('click', (e) => { e.stopPropagation(); input.click(); });

    input.addEventListener('change', function (event) {
        const files = event.target.files;
        errorMsg.textContent = '';
        previewContainer.innerHTML = ''; // Limpiar vistas previas
        let validFiles = 0;
        let errorCount = 0;

        if (files.length > 0) {
            for (const file of files) {
                // Validar
                if (!isFileTypeAllowed(file.type, allowedImageTypes)) {
                    errorCount++;
                    continue; // Saltar archivo
                }
                if (file.size > maxImageSize) {
                    errorCount++;
                    continue; // Saltar archivo
                }

                validFiles++;

                // Crear vista previa
                const reader = new FileReader();
                reader.onload = (e) => {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = 'galeria-preview-img';
                    previewContainer.appendChild(img);
                }
                reader.readAsDataURL(file);
            }

            if (errorCount > 0) {
                errorMsg.textContent = `${errorCount} ${errorCount === 1 ? 'archivo' : 'archivos'} se omitieron (Formato o Tamaño > 50MB).`;
            }

            updateGaleriaBoxState(validFiles);

        } else {
            updateGaleriaBoxState(0);
        }
    });
});