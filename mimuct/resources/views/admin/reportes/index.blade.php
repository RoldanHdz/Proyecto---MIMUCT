@extends('layouts.admin')

@section('main-extra-classes', 'bg-gray-50')
@section('title', 'Dashboard de Reportes')

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    @vite('resources/css/admin/reportes.css')
@endpush

@section('content')

    {{-- Encabezado de Página --}}
    <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-y-4 mb-10">
        <div>
            <h1 class="text-4xl font-bold tracking-tight text-gray-900 font-display">
                Dashboard de Reportes
            </h1>
            <p class="mt-1 text-xl text-gray-600">
                Filtra por fecha para generar gráficas y exportar a PDF.
            </p>
        </div>
        
        <a href="{{ route('admin.dashboard') }}" 
           class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i>
            Volver al Dashboard
        </a>
    </div>

    {{-- Contenedor de Filtros --}}
    <div class="bg-white shadow-md rounded-xl p-6 md:p-8 lg:p-10 w-full mx-auto mb-8">
        
        {{-- Formulario oculto para el PDF --}}
        <form id="pdf-form" action="{{ route('admin.reportes.pdf') }}" method="POST" target="_blank">
            @csrf
            {{-- Inputs ocultos para las imágenes de las gráficas --}}
            <input type="hidden" name="date_range" id="pdf_date_range">
            <input type="hidden" name="chart1" id="pdf_chart1">
            <input type="hidden" name="chart2" id="pdf_chart2">
            <input type="hidden" name="chart3" id="pdf_chart3">
            <input type="hidden" name="chart4" id="pdf_chart4">
            <input type="hidden" name="chart5" id="pdf_chart5">
            <input type="hidden" name="chart6" id="pdf_chart6">
        
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-end">
                {{-- Columna de Filtro --}}
                <div class="md:col-span-2">
                    <label for="date_range" class="flex items-center text-2xl font-bold text-gray-800 mb-3">
                        <i class="fas fa-calendar-alt w-6 h-6 mr-3 text-blue-600"></i>
                        Selecciona un Rango de Fechas
                    </label>
                    <input type="text" name="date_range_picker" id="date_range" placeholder="Elige las fechas para el reporte"
                           class="shadow-sm focus:ring-yellow-500 focus:border-yellow-500 block w-full text-lg border-gray-300 rounded-lg p-4">
                </div>
                
                {{-- Columna de Botones --}}
                <div class="flex flex-col sm:flex-row gap-4">
                    <button type="button" id="generar-reporte-btn" class="inline-flex items-center justify-center rounded-lg border border-transparent bg-yellow-400 px-6 py-3 text-lg font-semibold text-gray-900 shadow-sm hover:bg-yellow-500 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 transition-colors w-full">
                        <i class="fas fa-chart-line mr-2"></i>
                        Generar
                    </button>
                    <button type="submit" id="export-pdf-btn" class="inline-flex items-center justify-center rounded-lg border border-transparent bg-red-600 px-6 py-3 text-lg font-medium text-white shadow-sm hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-colors w-full" style="display:none;">
                        <i class="fas fa-file-pdf mr-2"></i>
                        Exportar PDF
                    </button>
                </div>
            </div>
        </form>
    </div>

    {{-- 
        BLOQUE DE CONTEXTO
        Este bloque siempre está visible y explica qué se va a ver.
    --}}
    <div class="bg-white shadow-md rounded-xl p-6 md:p-8 w-full mx-auto mb-8 border border-gray-200">
        <h2 class="text-2xl font-bold text-gray-800 mb-4 font-display flex items-center">
            <i class="fas fa-info-circle text-blue-500 mr-3"></i>
            ¿Qué estoy viendo?
        </h2>
        <p class="text-gray-600 text-base leading-relaxed mb-4">
            Estos reportes analizan todos los **grupos de visitantes** registrados por el personal del museo. Usa el filtro de fechas para explorar la afluencia y las tendencias a lo largo del tiempo.
        </p>
        <ul class="list-disc list-outside pl-5 space-y-2 text-gray-700">
            <li><strong>Visitantes por Día:</strong> Muestra el total de personas (sumando todos los grupos) que visitaron el museo cada día.</li>
            <li><strong>Afluencia por Mes / Día de la Semana:</strong> Compara el total de visitantes agrupados por mes o por día (Lunes, Martes, etc.) para ver patrones.</li>
            <li><strong>Duración de Recorridos:</strong> Clasifica cuántos grupos terminaron su visita en rangos de tiempo específicos (ej. 0-15 min, 16-30 min).</li>
            <li><strong>Comparativas (Género y Edad):</strong> Muestra la proporción del total de visitantes divididos por género (Hombres/Mujeres) y edad (Adultos/Menores).</li>
            <li><strong>Lugares de Procedencia:</strong> Cuenta cuántos *grupos* (no personas) se registraron desde cada ubicación (Estado o Extranjero).</li>
        </ul>
    </div>

    {{-- Indicador de Carga --}}
    <div id="loading-indicator" style="display: none;" class="text-center py-10 flex flex-col items-center justify-center">
        <svg class="animate-spin -ml-1 mr-3 h-10 w-10 text-yellow-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        <p class="text-2xl text-gray-600 mt-4 font-semibold">Generando reporte...</p>
    </div>

    {{-- Mensaje de Contexto --}}
    <div id="report-context" style="display: none;" class="mb-6 p-4 bg-blue-100 border border-blue-300 text-blue-800 rounded-lg shadow-md">
        <p class="font-medium">Mostrando resultados para el rango de fechas: <span class="font-bold"></span></p>
    </div>

    {{-- Contenedor de Gráficas --}}
    <div id="charts-container" style="display: none;" data-url="{{ route('admin.reportes.data') }}">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            
            <div class="bg-white p-6 rounded-xl shadow-md flex flex-col">
                <h3 class="text-2xl font-bold text-gray-900 font-display mb-4 pb-3 border-b border-gray-200">Visitantes por Día</h3>
                <div class="relative h-80">
                    <canvas id="visitantesPorDiaChart"></canvas>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-md flex flex-col">
                <h3 class="text-2xl font-bold text-gray-900 font-display mb-4 pb-3 border-b border-gray-200">Afluencia por Mes</h3>
                <div class="relative h-80">
                    <canvas id="visitasPorMesChart"></canvas>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-md flex flex-col">
                <h3 class="text-2xl font-bold text-gray-900 font-display mb-4 pb-3 border-b border-gray-200">Afluencia por Día de la Semana</h3>
                <div class="relative h-80">
                    <canvas id="visitasPorSemanaChart"></canvas>
                </div>
            </div>
            
            <div class="bg-white p-6 rounded-xl shadow-md flex flex-col">
                <h3 class="text-2xl font-bold text-gray-900 font-display mb-4 pb-3 border-b border-gray-200">Duración de Recorridos</h3>
                <div class="relative h-80">
                    <canvas id="duracionIntervalosChart"></canvas>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-md flex flex-col">
                <h3 class="text-2xl font-bold text-gray-900 font-display mb-4 pb-3 border-b border-gray-200">Comparativa por Género</h3>
                <div class="relative h-80">
                    <canvas id="comparativaGeneroChart"></canvas>
                </div>
            </div>
            
            <div class="bg-white p-6 rounded-xl shadow-md flex flex-col">
                <h3 class="text-2xl font-bold text-gray-900 font-display mb-4 pb-3 border-b border-gray-200">Comparativa por Edad</h3>
                <div class="relative h-80">
                    <canvas id="comparativaEdadChart"></canvas>
                </div>
            </div>

            <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-md flex flex-col">
                <h3 class="text-2xl font-bold text-gray-900 font-display mb-4 pb-3 border-b border-gray-200">Lugares de Procedencia</h3>
                <div class="procedencias-table-container">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-4 py-3 text-left text-sm font-medium text-gray-500 uppercase tracking-wider">Lugar</th>
                                <th scope="col" class="px-4 py-3 text-left text-sm font-medium text-gray-500 uppercase tracking-wider"># de Grupos</th>
                            </tr>
                        </thead>
                        <tbody id="procedencias-table-body" class="bg-white divide-y divide-gray-200">
                            {{-- JS llenará esta tabla --}}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{-- Librerías (CDN) --}}
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://npmcdn.com/flatpickr/dist/l10n/es.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>

    {{-- Script específico de la página (compilado por Vite) --}}
    @vite('resources/js/admin/pages/reportes-index.js')
@endpush