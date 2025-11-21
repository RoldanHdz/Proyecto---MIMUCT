@extends('layouts.admin')
@section('title', 'Editar Evento')

@push('styles')
    @vite('resources/css/admin/admin-forms.css')
@endpush

@section('content')

    {{-- 1. MODAL DE CONFIRMACIÓN --}}
    <x-admin.confirmation-modal />
    
    {{-- 2. LAYOUT DEL FORMULARIO --}}
    <x-admin.form-layout 
        title="Editar Evento"
        :routeBack="route('admin.eventos.index')"
        action="{{ route('admin.eventos.update', $evento) }}"
        method="PUT"
        buttonText="Actualizar Evento"
        hasFiles="true"
    >
        <p class="text-center text-gray-600 pt-8 mb-10 text-lg px-6 md:px-8">
            Modifica la información del evento: <span class="font-bold text-gray-800">{{ $evento->titulo }}</span>
        </p>

        {{-- PRIMERA SECCIÓN: DATOS GENERALES --}}
        <div class="p-6 md:p-8 bg-gray-50 border-t border-gray-200 shadow-inner rounded-b-lg">
            <h2 class="text-xl font-bold text-gray-800 mb-6">Información Básica</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-8">
                
                <x-admin.input-group 
                    name="titulo" 
                    label="Título del Evento" 
                    :required="true" 
                    icon="fas fa-tag"
                    :value="old('titulo', $evento->titulo)" 
                />

                <x-admin.input-group 
                    name="fecha_evento" 
                    label="Fecha del Evento" 
                    type="date"
                    :required="true" 
                    icon="fas fa-calendar-alt"
                    :value="old('fecha_evento', $evento->fecha_evento ? $evento->fecha_evento->format('Y-m-d') : '')" 
                />

                <div>
                    <label for="estado" class="flex items-center text-lg font-semibold text-gray-700 mb-2">
                        <i class="fas fa-cogs w-6 h-6 mr-2 text-indigo-600"></i>
                        Estado del Evento <span class="text-red-500 ml-1">*</span>
                    </label>
                    <select name="estado" 
                            id="estado" {{-- ID usado por el JS específico --}}
                            required 
                            class="shadow-sm focus:ring-yellow-500 focus:border-yellow-500 block w-full text-base border border-gray-300 rounded-md p-3 @error('estado') border-red-500 @enderror">
                        
                        <option value="pendiente" {{ old('estado', $evento->estado) == 'pendiente' ? 'selected' : '' }}>Pendiente (Mostrar Flyer)</option>
                        <option value="realizado" {{ old('estado', $evento->estado) == 'realizado' ? 'selected' : '' }}>Realizado (Mostrar Galería)</option>
                    </select>
                    @error('estado')
                        <p class="mt-1 text-sm text-red-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="md:col-span-2">
                    <x-admin.input-group 
                        name="descripcion" 
                        label="Descripción" 
                        type="textarea"
                        icon="fas fa-file-alt"
                        placeholder="Detalles del evento, invitados, etc."
                        :value="old('descripcion', $evento->descripcion)"
                    />
                </div>
            </div>
        </div>
        
        {{-- SECCIÓN CONDICIONAL DE ARCHIVOS --}}
        <div class="p-6 md:p-8 border-t border-gray-200 mt-6">
            <h2 class="text-xl font-bold text-gray-800 mb-6">Archivos del Evento</h2>

            {{-- CAMPO 1: FLYER (Controlado por form-scripts.js) --}}
            <div id="flyer-field" class="mb-8" style="{{ old('estado', $evento->estado) == 'pendiente' ? '' : 'display:none;' }}">
                <x-admin.file-input 
                    name="flyer" 
                    label="Flyer del Evento (Pendiente)" 
                    accept="image/jpeg,image/png,image/gif,image/svg+xml,image/webp" 
                    :required="false" {{-- No es requerido al editar --}}
                    maxSize="50MB"
                    helpText="Carga un nuevo flyer para reemplazar el actual. (Máx 50MB)"
                    :currentUrl="$evento->flyer_url ? asset('storage/'. $evento->flyer_url) : null"
                />
            </div>
            
            {{-- CAMPO 2: GALERÍA (Controlado por multi-file-upload.js) --}}
            <div id="imagenes-field-info" class="mb-8" style="{{ old('estado', $evento->estado) == 'realizado' ? '' : 'display:none;' }}">
                
                {{-- 1. Galería Actual --}}
                <label class="block text-lg font-semibold text-gray-700 mb-4">Galería Actual</label>
                @if($evento->estado == 'realizado' && $evento->imagenes->isNotEmpty())
                    <div class="mb-4 p-4 border rounded-md bg-gray-50">
                        <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-5 gap-4">
                            @foreach($evento->imagenes->sortBy('orden') as $imagen)
                                <div class="relative group">
                                    <img src="{{ asset('storage/' . $imagen->imagen_url) }}" alt="Imagen de galería" class="w-full h-24 object-cover rounded shadow galeria-preview-img">
                                    {{-- ¡Aquí puedes implementar la lógica de destroyImagen que planeamos! --}}
                                </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    <p class="text-sm text-gray-600 mb-4">Aún no hay imágenes en la galería para este evento.</p>
                @endif

                {{-- 2. Caja para AÑADIR NUEVAS imágenes--}}
                <label class="block text-lg font-semibold text-gray-700 mb-4">Añadir Nuevas Imágenes a la Galería</label>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    {{-- Usamos 'multi-file-upload-box' para que el JS 'form-scripts.js' lo ignore --}}
                    <div class="multi-file-upload-box md:col-start-2 border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:border-yellow-500 transition duration-200 flex flex-col items-center justify-between min-h-[250px]">
                        
                        <input type="file" name="imagenes_realizado[]" id="imagenes_realizado" 
                               accept="image/jpeg,image/png,image/gif,image/svg+xml,image/webp" 
                               class="hidden file-input-multi" {{-- Clase única para este JS --}}
                               data-preview-container="galeria-preview-container" 
                               data-placeholder="galeria-placeholder" 
                               data-action-btn="galeria-action-btn" 
                               data-error="galeria-error" 
                               data-filename="galeria-filename"
                               multiple>
                        
                        <div id="galeria-placeholder" class="flex flex-col items-center justify-center flex-grow">
                            <svg class="h-12 w-12 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"> <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" /> </svg>
                            <p class="mt-2 text-sm text-gray-600">Añadir imágenes (múltiples)</p>
                        </div>
                        
                        {{-- Contenedor para VISTAS PREVIAS de las nuevas imágenes --}}
                        <div id="galeria-preview-container" class="hidden flex flex-wrap justify-center gap-2 mt-2 max-h-40 overflow-y-auto">
                            {{-- JS llenará esto --}}
                        </div>

                        <span id="galeria-filename" class="text-xs text-gray-500 truncate w-full px-2 hidden"></span>
                        <p id="galeria-error" class="text-xs text-red-600 mt-1"></p>
                        <button type="button" id="galeria-action-btn" class="btn btn-sm mt-3 w-full action-button load bg-blue-500 hover:bg-blue-600 text-white">Cargar Imágenes</button>
                    </div>
                </div>
            </div>
        </div>
        
    </x-admin.form-layout>
@endsection

@push('scripts')
    {{-- Carga el script compartido para formularios --}}
    @vite('resources/js/admin/form-scripts.js')
    
    {{-- Carga el script específico para eventos --}}
    @vite('resources/js/admin/pages/eventos-form.js')

    {{-- Carga el script específico para galería de imagenes --}}
    @vite('resources/js/admin/multi-file-upload.js')
    
    {{-- Script Blade para manejo de ERRORES ESPECÍFICOS (Flyer o Galería) --}}
    @if ($errors->has('flyer') || $errors->has('imagenes_realizado.*'))
        @php
            $errorMessage = $errors->first('flyer') ?: $errors->first('imagenes_realizado.*');
            if (Str::contains($errorMessage, ['max', 'exceeds'])) {
                $errorMessage = "Una de las imágenes excede el tamaño máximo permitido (50 MB).";
            } elseif (Str::contains($errorMessage, 'flyer field is required')) {
                $errorMessage = "El campo Flyer es obligatorio cuando el estado es 'Pendiente'.";
            } else {
                $errorMessage = "Error al validar los archivos. Revise el formato o tamaño.";
            }
        @endphp
        <script>
            window.addEventListener('DOMContentLoaded', (event) => {
                window.openErrorModal(
                    "Error en Archivos",
                    "{{ $errorMessage }}",
                    "{{ route('admin.eventos.index') }}"
                );
            });
        </script>
    @endif
@endpush