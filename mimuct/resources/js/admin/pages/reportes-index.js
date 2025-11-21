/**
 * Lógica de JavaScript para la página de Reportes (reportes/index.blade.php)
 * - Inicializa flatpickr (calendario).
 * - Maneja la llamada AJAX para buscar datos.
 * - Dibuja las 6 gráficas de Chart.js.
 * - Prepara los datos para la exportación a PDF.
 */

// Registrar el plugin de etiquetas
Chart.register(ChartDataLabels);

// --- 1. CONFIGURACIÓN GLOBAL DE CHART.JS ---
Chart.defaults.font.family = "'Lato', sans-serif";
Chart.defaults.font.size = 13;
Chart.defaults.color = '#374151';
Chart.defaults.plugins.tooltip.titleFont.family = "'Playfair Display', serif";
Chart.defaults.plugins.tooltip.titleFont.size = 18;
Chart.defaults.plugins.datalabels.display = false;

document.addEventListener('DOMContentLoaded', function () {

    // --- 2. PALETA DE COLORES DEL MUSEO (Amarillo/Negro/Gris) ---
    const palette = {
        primary: 'rgba(250, 204, 21, 1)',
        primaryBg: 'rgba(250, 204, 21, 0.2)',
        secondary: 'rgba(202, 138, 4, 1)',
        secondaryBg: 'rgba(202, 138, 4, 0.2)',
        neutral: 'rgba(55, 65, 81, 1)',
        neutralBg: 'rgba(55, 65, 81, 0.2)',

        // Colores para Donut Charts 
        colorHombres: 'rgba(55, 65, 81, 1)',
        colorMujeres: 'rgba(250, 204, 21, 1)',
        colorAdultos: 'rgba(202, 138, 4, 1)',
        colorMenores: 'rgba(253, 224, 71, 1)',
    };

    // --- 3. REFERENCIAS DEL DOM ---
    const datePicker = flatpickr("#date_range", {
        mode: "range",
        dateFormat: "Y-m-d",
        locale: "es",
    });

    const generateBtn = document.getElementById('generar-reporte-btn');
    const chartsContainer = document.getElementById('charts-container');
    const loadingIndicator = document.getElementById('loading-indicator');
    const exportPdfBtn = document.getElementById('export-pdf-btn');
    const pdfForm = document.getElementById('pdf-form');
    const reportContext = document.getElementById('report-context'); // Mensaje de contexto

    // Objeto para almacenar las instancias de las gráficas
    let chartInstances = {};

    // --- 4. OPCIONES DE GRÁFICAS ---

    // Opciones para gráficas de Líneas y Barras
    const globalChartOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            tooltip: {
                callbacks: {
                    label: (context) => `${context.dataset.label}: ${context.parsed.y} Visitantes`
                }
            }
        },
        scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
    };

    // Opciones para gráficas de Donut (Edad y Género)
    const doughnutOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { labels: { font: { size: 14 } } },
            datalabels: {
                display: true, // Mostrar etiquetas
                formatter: (value, ctx) => {
                    const dataPoints = ctx.chart.data.datasets[0].data;
                    const total = dataPoints.reduce((a, b) => Number(a) + Number(b), 0);
                    if (total === 0) return '0%';
                    const percentage = (Number(value) / total * 100).toFixed(1) + '%';
                    return percentage;
                },
                color: '#fff', // Etiquetas blancas
                font: { family: "'Lato', sans-serif", weight: 'bold', size: 14 }
            }
        }
    };

    // Opciones para la gráfica de Duración
    const duracionOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            tooltip: {
                callbacks: {
                    label: (context) => `${context.dataset.label}: ${context.parsed.y} Recorridos`
                }
            },
        },
        scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
    };

    // --- 5. LÓGICA DE BÚSQUEDA Y RENDERIZADO ---

    generateBtn.addEventListener('click', function () {
        const dateRange = datePicker.input.value;
        if (!dateRange) {
            alert('Por favor, selecciona un rango de fechas.');
            return;
        }

        // Mostrar 'Cargando', ocultar 'Gráficas' y 'PDF'
        loadingIndicator.style.display = 'flex';
        chartsContainer.style.display = 'none';
        exportPdfBtn.style.display = 'none';
        reportContext.style.display = 'none'; // Ocultar contexto

        // Destruir gráficas anteriores
        Object.values(chartInstances).forEach(chart => {
            if (chart) chart.destroy();
        });
        chartInstances = {};

        // Llamada AJAX para obtener datos
        const dataUrl = document.getElementById('charts-container').dataset.url;

        fetch(`${dataUrl}?date_range=${dateRange}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error(`Error del servidor: ${response.status} ${response.statusText}`);
                }
                return response.json();
            })
            .then(data => {
                loadingIndicator.style.display = 'none';
                chartsContainer.style.display = 'grid';

                // --- 6. DIBUJAR GRÁFICAS ---

                // Card 1: Visitantes por Día (Línea Amarilla)
                chartInstances.visitantes = new Chart(document.getElementById('visitantesPorDiaChart'), {
                    type: 'line',
                    data: { labels: Object.keys(data.visitantesPorDia), datasets: [{ label: 'Total de Visitantes', data: Object.values(data.visitantesPorDia), borderColor: palette.primary, backgroundColor: palette.primaryBg, fill: true, tension: 0.1 }] },
                    options: globalChartOptions
                });

                // Card 2: Afluencia por Mes (Barra Amarilla Oscura)
                chartInstances.mes = new Chart(document.getElementById('visitasPorMesChart'), {
                    type: 'bar',
                    data: { labels: Object.keys(data.visitasPorMes), datasets: [{ label: 'Total de Visitantes', data: Object.values(data.visitasPorMes), backgroundColor: palette.secondaryBg, borderColor: palette.secondary, borderWidth: 1 }] },
                    options: globalChartOptions
                });

                // Card 3: Afluencia por Día de la Semana (Barra Amarilla)
                chartInstances.semana = new Chart(document.getElementById('visitasPorSemanaChart'), {
                    type: 'bar',
                    data: { labels: Object.keys(data.visitasPorSemana), datasets: [{ label: 'Total de Visitantes', data: Object.values(data.visitasPorSemana), backgroundColor: palette.primaryBg, borderColor: palette.primary, borderWidth: 1 }] },
                    options: globalChartOptions
                });

                // Card 4: Duración de Recorridos (Barra Gris)
                chartInstances.duracion = new Chart(document.getElementById('duracionIntervalosChart'), {
                    type: 'bar',
                    data: {
                        labels: Object.keys(data.duracionIntervalos),
                        datasets: [{ label: 'Número de Recorridos', data: Object.values(data.duracionIntervalos), backgroundColor: palette.neutralBg, borderColor: palette.neutral, borderWidth: 1 }]
                    },
                    options: duracionOptions
                });

                // Card 5: Comparativa por Género (Donut Gris/Amarillo)
                chartInstances.genero = new Chart(document.getElementById('comparativaGeneroChart'), {
                    type: 'doughnut',
                    data: {
                        labels: ['Hombres', 'Mujeres'],
                        datasets: [{
                            data: [data.comparativaGenero.total_hombres, data.comparativaGenero.total_mujeres],
                            backgroundColor: [palette.colorHombres, palette.colorMujeres], borderWidth: 2, borderColor: '#fff'
                        }]
                    },
                    options: doughnutOptions
                });

                // Card 6: Comparativa por Edad (Donut Amarillos)
                chartInstances.edad = new Chart(document.getElementById('comparativaEdadChart'), {
                    type: 'doughnut',
                    data: {
                        labels: ['Adultos', 'Menores de Edad'],
                        datasets: [{
                            data: [data.comparativaEdades.total_adultos, data.comparativaEdades.total_menores],
                            backgroundColor: [palette.colorAdultos, palette.colorMenores], borderWidth: 2, borderColor: '#fff'
                        }]
                    },
                    options: doughnutOptions
                });

                // Card 7: Tabla de Procedencias
                const procedenciasTbody = document.getElementById('procedencias-table-body');
                procedenciasTbody.innerHTML = '';
                if (data.tablaProcedencias && data.tablaProcedencias.length > 0) {
                    data.tablaProcedencias.forEach(item => {
                        const row = `<tr class="bg-white hover:bg-gray-50"><td class="px-4 py-3 text-base text-gray-700">${item.nombre_lugar}</td><td class="px-4 py-3 text-base font-medium text-gray-900">${item.total_grupos}</td></tr>`;
                        procedenciasTbody.innerHTML += row;
                    });
                } else {
                    procedenciasTbody.innerHTML = '<tr><td colspan="2" class="px-4 py-10 text-center text-gray-500">Sin datos</td></tr>';
                }

                // --- 7. Mensaje de Contexto y Lógica PDF ---
                setTimeout(() => {
                    reportContext.querySelector('span').textContent = dateRange;
                    reportContext.style.display = 'block';

                    pdfForm.querySelector('#pdf_date_range').value = dateRange;
                    if (chartInstances.visitantes) pdfForm.querySelector('#pdf_chart1').value = chartInstances.visitantes.toBase64Image();
                    if (chartInstances.mes) pdfForm.querySelector('#pdf_chart2').value = chartInstances.mes.toBase64Image();
                    if (chartInstances.semana) pdfForm.querySelector('#pdf_chart3').value = chartInstances.semana.toBase64Image();
                    if (chartInstances.genero) pdfForm.querySelector('#pdf_chart4').value = chartInstances.genero.toBase64Image();
                    if (chartInstances.edad) pdfForm.querySelector('#pdf_chart5').value = chartInstances.edad.toBase64Image();
                    if (chartInstances.duracion) pdfForm.querySelector('#pdf_chart6').value = chartInstances.duracion.toBase64Image();

                    exportPdfBtn.style.display = 'inline-flex';
                }, 1000);
            })
            .catch(error => {
                loadingIndicator.style.display = 'none';
                alert('Ocurrió un error al generar el reporte. Revisa la consola para más detalles.');
                console.error('Error:', error);
            });
    });
});