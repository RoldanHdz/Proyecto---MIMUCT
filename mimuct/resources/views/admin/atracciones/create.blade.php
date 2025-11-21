@extends('layouts.admin')
@section('title', 'Crear Nueva Atracción')

@section('content')

    {{-- 
        1. INCLUYE EL COMPONENTE MODAL DE CONFIRMACIÓN DE ERRORES: 
           Este componente se utiliza para mostrar errores específicos en un modal emergente. --}}
           
    <x-admin.confirmation-modal />
    
    {{-- 
        2. UTILIZA EL COMPONENTE FORM-LAYOUT: 
    --}}
    <x-admin.form-layout 
        title="Registrar Nueva Atracción"
        :routeBack="route('admin.atracciones.index')"
        action="{{ route('admin.atracciones.store') }}"
        method="POST"
        buttonText="Crear Atracción"
        hasFiles="true"
    >
        {{-- Subtítulo se queda en el slot para mantenerlo dentro del contenedor blanco --}}
        <p class="text-center text-gray-600 pt-8 mb-10 text-lg px-6 md:px-8">
            Completa la información para añadir una atracción turística. Los campos marcados con (*) son obligatorios.
        </p>

        {{-- PRIMERA SECCIÓN: DATOS GENERALES --}}
        <div class="p-6 md:p-8 bg-gray-50 border-t border-gray-200 shadow-inner rounded-b-lg">
            <h2 class="text-xl font-bold text-gray-800 mb-6">Información Básica</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-8">
                
                {{-- Campo 1: Nombre de la Atracción --}}
                <x-admin.input-group 
                    name="nombre" 
                    label="Nombre de la Atracción" 
                    :required="true" 
                    icon="fas fa-tag"
                    placeholder="Ej: Cascada de Puxtla"
                    :value="old('nombre')" 
                />

                {{-- Campo 2: Sala Asociada (Select) --}}
                <div>
                    <label for="sala_id" class="flex items-center text-lg font-semibold text-gray-700 mb-2">
                        <i class="fas fa-door-open w-6 h-6 mr-2 text-indigo-600"></i>
                        Sala Asociada <span class="text-red-500 ml-1">*</span>
                    </label>
                    <select name="sala_id" 
                            id="sala_id" 
                            required 
                            class="shadow-sm focus:ring-yellow-500 focus:border-yellow-500 block w-full text-base border border-gray-300 rounded-md p-3 @error('sala_id') border-red-500 @enderror">
                        
                        <option value="" disabled selected>-- Seleccione una sala --</option>
                        @foreach($salas as $sala)
                            <option value="{{ $sala->id }}" {{ old('sala_id') == $sala->id ? 'selected' : '' }}>
                                {{ $sala->nombre }}
                            </option>
                        @endforeach
                    </select>
                    @error('sala_id')
                        <p class="mt-1 text-sm text-red-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- SEGUNDA SECCIÓN: DETALLES Y DESCRIPCIÓN --}}
        <div class="p-6 md:p-8 border-t border-gray-200 mt-6">
            <h2 class="text-xl font-bold text-gray-800 mb-6">Detalles y Ubicación</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-8">
                
                {{-- Campo 3: Ubicación --}}
                <x-admin.input-group 
                    name="ubicacion" 
                    label="Ubicación (URL de Maps o dirección)" 
                    icon="fas fa-map-marker-alt"
                    placeholder="Ej: Link de Google Maps"
                    :value="old('ubicacion')"
                />
                
                {{-- Campo 4: Descripción (Textarea, ocupa 2 columnas) --}}
                <div class="md:col-span-2">
                    <x-admin.input-group 
                        name="descripcion" 
                        label="Descripción Detallada" 
                        type="textarea"
                        icon="fas fa-file-alt"
                        placeholder="Historia y detalles de la atracción..."
                    />
                </div>
            </div>
        </div>
        
        {{-- TERCERA SECCIÓN: SUBIDA DE ARCHIVO --}}
        <div class="p-6 md:p-8 border-t border-gray-200 mt-6">
            <h2 class="text-xl font-bold text-gray-800 mb-6">Archivos Multimedia</h2>
            
            <x-admin.file-input 
                name="imagen" 
                label="Imagen Principal" 
                accept="image/*"
                :required="true"
                maxSize="50MB"
                helpText="La imagen se usará como portada. Formatos: JPG, PNG, WEBP."
            />

            {{-- 
                LISTA DE FORMATOS PERMITIDOS (Informativa)
            --}}
            <div class="mt-6 p-4 bg-gray-100 border border-gray-200 rounded-lg text-sm text-gray-700">
                <h4 class="font-semibold mb-2">Límites y Formatos de Archivos:</h4>
                <ul class="list-disc list-inside space-y-1">
                    <li><strong>Imagen Principal:</strong> JPG, JPEG, PNG, GIF, SVG, WEBP (Máx: 50MB)</li>
                </ul>
            </div>
        </div>
        
    </x-admin.form-layout>
@endsection

@push('scripts')
    {{-- Cargar los scripts compartidos para todos los formularios. --}}
    @vite('resources/js/admin/form-scripts.js')
    
    {{-- 
        Script Blade para manejo de ERRORES ESPECÍFICOS (Duplicado)
        Muestra el error específico en el modal de confirmación.
    --}}
    @error('nombre')
        <script>
            window.addEventListener('DOMContentLoaded', (event) => {
                // Llamamos a la función global de JS para mostrar el error en el modal.
                window.openErrorModal(
                    "Error de Duplicado",
                    "El nombre de la atracción '{{ old('nombre') }}' ya está en uso. Por favor, elige uno diferente.",
                    "{{ route('admin.atracciones.index') }}" // Ruta para volver
                );
            });
        </script>
    @enderror
@endpush