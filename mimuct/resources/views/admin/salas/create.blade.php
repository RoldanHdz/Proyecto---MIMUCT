@extends('layouts.admin')
@section('title', 'Crear Nueva Sala')

@push('styles')
    @vite('resources/css/admin/admin-forms.css')
@endpush

@section('content')

    {{-- 1. MODAL DE CONFIRMACIÓN (Reutilizado) --}}
    <x-admin.confirmation-modal />
    
    {{-- 2. LAYOUT DEL FORMULARIO (Reutilizado) --}}
    <x-admin.form-layout 
        title="Registrar Nueva Sala"
        :routeBack="route('admin.salas.index')"
        action="{{ route('admin.salas.store') }}"
        method="POST"
        buttonText="Guardar Sala"
        hasFiles="true"
    >
        <p class="text-center text-gray-600 pt-8 mb-10 text-lg px-6 md:px-8">
            Completa la información para registrar una nueva sala en el museo.
        </p>

        {{-- PRIMERA SECCIÓN: DATOS GENERALES --}}
        <div class="p-6 md:p-8 bg-gray-50 border-t border-gray-200 shadow-inner rounded-b-lg">
            <h2 class="text-xl font-bold text-gray-800 mb-6">Información Básica</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-8">
                
                {{-- Campo 1: Nombre de la Sala --}}
                <x-admin.input-group 
                    name="nombre" 
                    label="Nombre de la Sala" 
                    :required="true" 
                    icon="fas fa-tag"
                    placeholder="Ej: Sala de Arqueología"
                    :value="old('nombre')" 
                />

                {{-- Campo 2: URL de Imagen 360 --}}
                <x-admin.input-group 
                    name="imagen_360_url" 
                    label="URL de la Imagen 360° (Kuula)" 
                    :required="false" 
                    icon="fas fa-link"
                    placeholder="Pega el enlace 'embed' de Kuula aquí"
                    :value="old('imagen_360_url')" 
                />
                
                {{-- Campo 3: Descripción --}}
                <div class="md:col-span-2">
                    <x-admin.input-group 
                        name="descripcion" 
                        label="Descripción" 
                        type="textarea"
                        icon="fas fa-file-alt"
                        placeholder="Breve descripción de la temática de la sala..."
                        :value="old('descripcion')"
                    />
                </div>
            </div>
        </div>
        
        {{-- SEGUNDA SECCIÓN: SUBIDA DE ARCHIVOS --}}
        <div class="p-6 md:p-8 border-t border-gray-200 mt-6">
            <h2 class="text-xl font-bold text-gray-800 mb-6">Archivos Multimedia</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-4xl mx-auto">

                {{-- Caja Imagen Principal --}}
                <div class="file-upload-box border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:border-yellow-500 transition duration-200 flex flex-col items-center justify-between min-h-[250px]">
                    <input type="file" name="imagen" id="imagen" accept="image/jpeg,image/png,image/jpg,image/gif,image/svg,image/webp" class="hidden file-input" 
                           data-preview="imagen-preview" data-placeholder="imagen-placeholder" 
                           data-action-btn="imagen-action-btn" data-error="imagen-error" 
                           data-filename="imagen-filename" data-max-size="50MB">
                    
                    <div id="imagen-placeholder" class="flex flex-col items-center justify-center flex-grow">
                        <i class="fas fa-image h-12 w-12 text-gray-400"></i>
                        <p class="mt-2 text-sm text-gray-600">Imagen Principal (Requerida)</p>
                    </div>
                    <img id="imagen-preview" src="#" alt="Vista previa imagen" class="hidden mx-auto max-h-32 w-auto object-contain mb-2 rounded">
                    <span id="imagen-filename" class="text-xs text-gray-500 truncate w-full px-2 hidden"></span>
                    <p id="imagen-error" class="text-xs text-red-600 mt-1"></p>
                    <button type="button" id="imagen-action-btn" class="btn btn-sm mt-3 w-full action-button load" data-input-id="imagen">Cargar</button>
                </div>

                {{-- Caja Video --}}
                <div class="file-upload-box border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:border-yellow-500 transition duration-200 flex flex-col items-center justify-between min-h-[250px]">
                    <input type="file" name="video" id="video" accept="video/mp4,video/quicktime,video/ogg" class="hidden file-input" 
                           data-preview="video-preview" data-placeholder="video-placeholder" 
                           data-action-btn="video-action-btn" data-error="video-error" 
                           data-filename="video-filename" data-max-size="100MB">
                    
                    <div id="video-placeholder" class="flex flex-col items-center justify-center flex-grow">
                        <i class="fas fa-video h-12 w-12 text-gray-400"></i>
                        <p class="mt-2 text-sm text-gray-600">Video (Opcional)</p>
                    </div>
                    <video id="video-preview" controls class="hidden mx-auto max-h-32 w-auto mb-2 rounded"></video>
                    <span id="video-filename" class="text-xs text-gray-500 truncate w-full px-2 hidden"></span>
                    <p id="video-error" class="text-xs text-red-600 mt-1"></p>
                    <button type="button" id="video-action-btn" class="btn btn-sm mt-3 w-full action-button load" data-input-id="video">Cargar</button>
                </div>
            </div>

            {{-- Leyenda de Formatos y Límites--}}
            <div class="mt-6 p-4 bg-gray-100 border border-gray-200 rounded-lg text-sm text-gray-700">
                <h4 class="font-semibold mb-2">Límites y Formatos de Archivos:</h4>
                <ul class="list-disc list-inside space-y-1">
                    <li><strong>Imagen Principal:</strong> JPG, PNG, WEBP, GIF, SVG (Máx: 50MB)</li>
                    <li><strong>Video:</strong> MP4, MOV, OGG (Máx: 100MB)</li>
                    <li><strong>URL Imagen 360:</strong> Enlace 'embed' de Kuula (ej: https://kuula.co/embed/...)</li>
                </ul>
            </div>
        </div>
        
    </x-admin.form-layout>
@endsection

@push('scripts')
    {{-- Carga el script compartido (Modal "Volver" y Errores) --}}
    @vite('resources/js/admin/form-scripts.js')
    
    {{-- Carga el script específico de esta vista --}}
    @vite('resources/js/admin/pages/sala-form.js')
    
    {{-- Script de Error para 'nombre' duplicado --}}
    @error('nombre')
        <script>
            window.addEventListener('DOMContentLoaded', (event) => {
                window.openErrorModal(
                    "Error de Duplicado",
                    "El nombre de la sala '{{ old('nombre') }}' ya está en uso. Por favor, elige uno diferente.",
                    "{{ route('admin.salas.index') }}"
                );
            });
        </script>
    @enderror
@endpush