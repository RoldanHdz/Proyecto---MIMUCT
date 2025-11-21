/**
 * Lógica Específica para la página de Creación de Registros.
 * - Cálculo de totales.
 * - Procedencias dinámicas.
 * - Lógica de Cámara Web.
 */
document.addEventListener('DOMContentLoaded', function () {

    // --- 1. Lógica de Cálculo de Totales ---
    const totalInput = document.getElementById('total_visitantes');
    const adultosInput = document.getElementById('adultos');
    const menoresInput = document.getElementById('menores_edad');
    const hombresInput = document.getElementById('hombres');
    const mujeresInput = document.getElementById('mujeres');
    const genderSumIndicator = document.getElementById('gender-sum-indicator');

    function updateTotalAndCheckSums() {
        if (!totalInput) return; // Salir si los elementos no existen

        const adultos = parseInt(adultosInput.value) || 0;
        const menores = parseInt(menoresInput.value) || 0;
        const total = adultos + menores;
        totalInput.value = total;

        const hombres = parseInt(hombresInput.value) || 0;
        const mujeres = parseInt(mujeresInput.value) || 0;
        genderSumIndicator.innerHTML = '';
        genderSumIndicator.classList.remove('alert-warning', 'alert-success');

        if (total > 0) {
            if (hombres + mujeres !== total) {
                genderSumIndicator.innerHTML = '¡La suma de hombres y mujeres (' + (hombres + mujeres) + ') debe coincidir con el total (' + total + ')!';
                genderSumIndicator.classList.add('alert-warning');
            } else {
                genderSumIndicator.innerHTML = 'La suma de género coincide con el total.';
                genderSumIndicator.classList.add('alert-success');
            }
        }
    }

    [adultosInput, menoresInput, hombresInput, mujeresInput].forEach(input => {
        if (input) input.addEventListener('input', updateTotalAndCheckSums);
    });
    // Calcular al cargar la página
    updateTotalAndCheckSums();


    // --- 2. Lógica de Procedencias ---
    const procedenciasContainer = document.getElementById('procedencias-container');
    const addProcedenciaBtn = document.getElementById('add-procedencia-btn');
    const procedenciaTemplate = document.getElementById('procedencia-template');

    if (addProcedenciaBtn && procedenciasContainer && procedenciaTemplate) {
        addProcedenciaBtn.addEventListener('click', () => {
            const newProcedencia = procedenciaTemplate.content.cloneNode(true);
            newProcedencia.querySelector('.remove-procedencia-btn').addEventListener('click', (e) => {
                e.target.closest('.procedencia-item').remove();
            });
            procedenciasContainer.appendChild(newProcedencia);
        });

        // Listener para botones de eliminar (para items restaurados por 'old')
        document.querySelectorAll('.remove-procedencia-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.target.closest('.procedencia-item').remove();
            });
        });
    }

    // --- 3. Lógica de Cámara Web ---
    let stream = null;
    const webcamBox = document.getElementById('webcam-box');
    const placeholder = document.getElementById('webcam-placeholder');
    const video = document.getElementById('webcam-preview');
    const canvas = document.getElementById('webcam-canvas');
    const snapshotPreview = document.getElementById('snapshot-preview');
    const fileInput = document.getElementById('camera-input');
    const takeBtn = document.getElementById('take-snapshot-btn');
    const clearBtn = document.getElementById('clear-snapshot-btn');

    if (webcamBox) {
        async function activateCamera() {
            if (stream) stream.getTracks().forEach(track => track.stop());

            try {
                stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' }, audio: false });
                video.srcObject = stream;

                placeholder.classList.add('hidden');
                snapshotPreview.classList.add('hidden');
                clearBtn.classList.add('hidden');

                video.classList.remove('hidden');
                takeBtn.classList.remove('hidden');

                fileInput.value = null; // Limpiar input de archivo
                webcamBox.classList.remove('cursor-pointer');

            } catch (err) {
                console.error("Error al acceder a la cámara:", err);
                alert("No se pudo acceder a la cámara. Asegúrate de haber dado permiso.");
                placeholder.classList.remove('hidden');
                webcamBox.classList.add('cursor-pointer');
            }
        }

        // Al hacer clic en la Caja (Placeholder)
        webcamBox.addEventListener('click', () => {
            if (!placeholder.classList.contains('hidden')) {
                activateCamera();
            }
        });

        // Al hacer clic en "Tomar Foto"
        takeBtn.addEventListener('click', (e) => {
            e.stopPropagation();

            const context = canvas.getContext('2d');
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            context.translate(canvas.width, 0);
            context.scale(-1, 1);
            context.drawImage(video, 0, 0, canvas.width, canvas.height);

            const dataUrl = canvas.toDataURL('image/jpeg', 0.9);
            snapshotPreview.src = dataUrl;

            video.classList.add('hidden');
            takeBtn.classList.add('hidden');
            snapshotPreview.classList.remove('hidden');
            clearBtn.classList.remove('hidden');

            // Convertir a File y asignarlo al input oculto
            canvas.toBlob(blob => {
                const file = new File([blob], 'visita_snapshot.jpg', { type: 'image/jpeg' });
                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(file);
                fileInput.files = dataTransfer.files;
            }, 'image/jpeg', 0.9);

            if (stream) {
                stream.getTracks().forEach(track => track.stop());
                stream = null;
            }
        });

        // Al hacer clic en "Tomar Otra"
        clearBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            webcamBox.classList.add('cursor-pointer');
            activateCamera(); // Reinicia el proceso
        });
    }

});