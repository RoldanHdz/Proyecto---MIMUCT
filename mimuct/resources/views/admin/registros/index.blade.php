@extends('layouts.admin')
@section('title', 'Registro de Visitas')

@section('content')

    <x-admin.index-layout 
        title="Visitas MIMUCT" 
        routeCreate="admin.registros.create" 
        entityName="Visita">

        {{-- SECCIÓN VISITAS DEL DÍA --}}
        <section class="mb-8"> 
            <h2 class="border-b-2 border-gray-300 pb-2 mb-5 text-2xl font-semibold text-gray-800">
                Visitas del Día
            </h2>
            
            <div class="table-scroll-container max-h-[60vh] overflow-y-auto border border-gray-200 rounded-lg bg-white shadow-sm">
                @include('admin.registros._tabla_registros', [
                    'registros' => $visitasHoy,
                    'empty_message' => 'No hay visitas registradas hoy.'
                ])
            </div>
            <div class="mt-8">
                {{ $visitasHoy->links('pagination::tailwind') }}
            </div>
        </section>

        <hr class="my-6 border-t border-gray-200">

        {{-- SECCIÓN PANEL DE BÚSQUEDA --}}
        <section class="mb-6">
            {{-- Contenedor unificado con el estilo de las tablas --}}
            <div class="bg-white shadow-lg rounded-lg border border-gray-200 overflow-hidden">
                
                {{-- Cabecera colapsable --}}
                <div class="flex justify-between items-center cursor-pointer p-4 bg-gray-50 border-b border-gray-200" id="toggle-filter-btn">
                    <div class="flex items-center">
                        <i class="fas fa-search text-gray-400 mr-3"></i>
                        <h3 class="m-0 text-xl font-semibold text-gray-700">
                            Búsqueda Avanzada por Fecha
                        </h3>
                    </div>
                    <i class="filter-toggle-icon fas fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                </div>

                {{-- Panel colapsable --}}
                <div id="filter-panel" data-has-filters="{{ $hasFilters ? 'true' : 'false' }}" class="bg-white">
                    <form action="{{ route('admin.registros.index') }}" method="GET" class="p-6">
                        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-end gap-5">
                            <div class="form-group w-full sm:w-1/3">
                                <label for="date_range" class="block text-sm font-medium text-gray-700 mb-1">Rango de Fechas</label>
                                <input type="text" name="date_range" id="date_range" value="{{ request('date_range') }}" placeholder="Selecciona un rango de fechas"
                                       class="shadow-sm focus:ring-yellow-500 focus:border-yellow-500 block w-full text-base border border-gray-300 rounded-md p-2.5">
                            </div>
                            <div class="flex items-end gap-3">
                                <button type="submit" name="buscar" value="true" class="inline-flex items-center px-4 py-2.5 border border-transparent rounded-md shadow-sm text-base font-medium text-gray-800 bg-yellow-400 hover:bg-yellow-500 transition">
                                    <i class="fas fa-search mr-2"></i>Buscar
                                </button>
                                <a href="{{ route('admin.registros.index') }}" class="inline-flex items-center px-4 py-2.5 border border-gray-300 rounded-md shadow-sm text-base font-medium text-gray-700 bg-white hover:bg-gray-50 transition">
                                    Limpiar
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </section>

        {{-- SECCIÓN RESULTADOS HISTÓRICOS (Solo si hay filtros) --}}
        @if($hasFilters)
            <hr class="my-6 border-t border-gray-200">
            <section class="mb-8">
                <h2 class="border-b-2 border-gray-300 pb-2 mb-5 text-2xl font-semibold text-gray-800">
                    Resultados de la Búsqueda
                </h2>

                <div class="table-scroll-container max-h-[60vh] overflow-y-auto border border-gray-200 rounded-lg bg-white shadow-sm">
                    @include('admin.registros._tabla_registros', [
                        'registros' => $resultadosBusqueda,
                        'empty_message' => 'No se encontraron resultados para los filtros seleccionados.'
                    ])
                </div>

                <div class="mt-8">
                    {{ $resultadosBusqueda->links('pagination::tailwind') }}
                </div>
            </section>
        @endif

    </x-admin.index-layout>
@endsection

@push('styles')
    {{-- Carga el CSS para el calendario y los estilos de esta página --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    @vite('resources/css/admin/registros.css')
@endpush

@push('scripts')
    {{-- Carga el JS para el calendario (CDN) --}}
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://npmcdn.com/flatpickr/dist/l10n/es.js"></script>
    
    {{-- Carga el JS específico de esta página (compilado por Vite) --}}
    @vite('resources/js/admin/pages/registros-index.js')
@endpush