@extends('layouts.admin')
@section('title', 'Crear Nuevo Evento')

@push('styles')
    @vite('resources/css/admin/admin-forms.css')
@endpush

@section('content')

    {{-- 1. MODAL DE CONFIRMACIÓN --}}
    <x-admin.confirmation-modal />
    
    {{-- 2. LAYOUT DEL FORMULARIO --}}
    <x-admin.form-layout 
        title="Registrar Nuevo Evento"
        :routeBack="route('admin.eventos.index')"
        action="{{ route('admin.eventos.store') }}"
        method="POST"
        buttonText="Crear Evento"
        hasFiles="true"
    >
        {{-- Subtítulo --}}
        <p class="text-center text-gray-600 pt-8 mb-10 text-lg px-6 md:px-8">
            Completa la información para añadir un nuevo evento al museo.
        </p>

        {{-- PRIMERA SECCIÓN: DATOS GENERALES --}}
        <div class="p-6 md:p-8 bg-gray-50 border-t border-gray-200 shadow-inner rounded-b-lg">
            <h2 class="text-xl font-bold text-gray-800 mb-6">Información Básica</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-8">
                
                {{-- Campo 1: Título --}}
                <x-admin.input-group 
                    name="titulo" 
                    label="Título del Evento" 
                    :required="true" 
                    icon="fas fa-tag"
                    placeholder="Ej: Noche de Museo"
                    :value="old('titulo')" 
                />

                {{-- Campo 2: Fecha del Evento --}}
                <x-admin.input-group 
                    name="fecha_evento" 
                    label="Fecha del Evento" 
                    type="date"
                    :required="true" 
                    icon="fas fa-calendar-alt"
                    :value="old('fecha_evento')" 
                />

                {{-- Campo 3: Estado (Select) --}}
                <div>
                    <label for="estado" class="flex items-center text-lg font-semibold text-gray-700 mb-2">
                        <i class="fas fa-cogs w-6 h-6 mr-2 text-indigo-600"></i>
                        Estado del Evento <span class="text-red-500 ml-1">*</span>
                    </label>
                    <select name="estado" 
                            id="estado" {{-- ID usado por el JS específico --}}
                            required 
                            class="shadow-sm focus:ring-yellow-500 focus:border-yellow-500 block w-full text-base border border-gray-300 rounded-md p-3 @error('estado') border-red-500 @enderror">
                        
                        <option value="pendiente" {{ old('estado', 'pendiente') == 'pendiente' ? 'selected' : '' }}>Pendiente (Mostrar Flyer)</option>
                        <option value="realizado" {{ old('estado') == 'realizado' ? 'selected' : '' }}>Realizado (Mostrar Galería)</option>
                    </select>
                    @error('estado')
                        <p class="mt-1 text-sm text-red-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>
                
                {{-- Campo 4: Descripción --}}
                <div class="md:col-span-2">
                    <x-admin.input-group 
                        name="descripcion" 
                        label="Descripción" 
                        type="textarea"
                        icon="fas fa-file-alt"
                        placeholder="Detalles del evento, invitados, etc."
                        :value="old('descripcion')"
                    />
                </div>
            </div>
        </div>
        
        {{-- SECCIÓN CONDICIONAL DE ARCHIVOS --}}
        <div class="p-6 md:p-8 border-t border-gray-200 mt-6">
            <h2 class="text-xl font-bold text-gray-800 mb-6">Archivos del Evento</h2>

            {{-- CAMPO 1: FLYER (Controlado por JS) --}}
            <div id="flyer-field" class="mb-8" style="display:none;">
                <x-admin.file-input 
                    name="flyer" 
                    label="Flyer del Evento (Pendiente)" 
                    accept="image/jpeg,image/png,image/gif,image/svg+xml,image/webp" 
                    :required="true"
                    maxSize="50MB" {{-- Límite de 50MB --}}
                    helpText="El flyer es obligatorio si el estado es 'Pendiente'. (Máx 50MB)"
                />
            </div>
            
            {{-- CAMPO 2: INFO GALERÍA (Controlado por JS) --}}
            <div id="imagenes-field-info" class="mb-8 p-4 bg-yellow-100 border border-yellow-300 rounded-lg text-sm text-yellow-800" style="display:none;">
                Podrás añadir la galería de imágenes después de guardar el evento. Guarda ahora y luego presiona "Editar" en el evento que acabas de crear.
            </div>

            {{-- 
                Información sobre límites y formatos de archivos
            --}}
            <div class="mt-6 p-4 bg-gray-100 border border-gray-200 rounded-lg text-sm text-gray-700">
                <h4 class="font-semibold mb-2">Límites y Formatos de Archivos:</h4>
                <ul class="list-disc list-inside space-y-1">
                    <li><strong>Flyer (Eventos Pendientes):</strong> JPG, PNG, WEBP, GIF, SVG (Máx: 50MB)</li>
                </ul>
            </div>

        </div>
        
    </x-admin.form-layout>
@endsection

@push('scripts')
    {{-- Carga los scripts compartidos para formularios --}}
    @vite('resources/js/admin/form-scripts.js')
    
    {{-- Carga el script específico para esta página --}}
    @vite('resources/js/admin/pages/eventos-form.js')
    
    {{-- Script Blade para manejo de ERRORES ESPECÍFICOS (Flyer) --}}
    @if ($errors->has('flyer'))
        @php
            // Traducir el error de 'flyer' a un mensaje
            $flyerErrorMessage = "El campo Flyer es obligatorio cuando el estado es 'Pendiente', o el archivo excede los 50MB/formato no permitido.";
        @endphp
        <script>
            window.addEventListener('DOMContentLoaded', (event) => {
                window.openErrorModal(
                    "Error en el Flyer",
                    "{{ $flyerErrorMessage }}",
                    "{{ route('admin.eventos.index') }}" // Ruta para volver
                );
            });
        </script>
    @endif
@endpush