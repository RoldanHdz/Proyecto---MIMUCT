@extends('layouts.admin')
@section('title', 'Crear Nueva Pieza')

@push('styles')
    @vite('resources/css/admin/admin-forms.css')
@endpush

@section('content')

    {{-- 1. MODAL DE CONFIRMACIÓN --}}
    {{-- Se usa para el botón "Volver" y para los errores de validación --}}
    <x-admin.confirmation-modal />
    
    {{-- 2. LAYOUT DEL FORMULARIO--}}
    <x-admin.form-layout 
        title="Registrar Nueva Pieza"
        :routeBack="route('admin.piezas.index')"
        action="{{ route('admin.piezas.store') }}"
        method="POST"
        buttonText="Guardar Pieza"
        hasFiles="true"
    >
        {{-- Subtítulo --}}
        <p class="text-center text-gray-600 pt-8 mb-10 text-lg px-6 md:px-8">
            Completa la información para catalogar una nueva pieza en el museo.
        </p>

        {{-- PRIMERA SECCIÓN: DATOS GENERALES --}}
        <div class="p-6 md:p-8 bg-gray-50 border-t border-gray-200 shadow-inner rounded-b-lg">
            <h2 class="text-xl font-bold text-gray-800 mb-6">Información Básica</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-8">
                
                {{-- Campo 1: Nombre de la Pieza --}}
                <x-admin.input-group 
                    name="nombre" 
                    label="Nombre de la Pieza" 
                    :required="true" 
                    icon="fas fa-tag"
                    placeholder="Ej: Vasija Prehispánica"
                    :value="old('nombre')" 
                />

                {{-- Campo 2: Número de Inventario --}}
                <x-admin.input-group 
                    name="numero_inventario" 
                    label="Número de Inventario (Opcional)"
                    :required="false" 
                    icon="fas fa-barcode" {{-- Icono más semántico --}}
                    placeholder="Ej: INV-0001 (dejar vacío para autogenerar)"
                    :value="old('numero_inventario')" 
                >
                    {{-- Slot de Ayuda (para texto extra) --}}
                    <x-slot name="help">
                        Si se deja vacío, se generará un número automáticamente.
                    </x-slot>
                </x-admin.input-group>

                {{-- Campo 3: Sala (Select) --}}
                <div>
                    <label for="sala_id" class="flex items-center text-lg font-semibold text-gray-700 mb-2">
                        <i class="fas fa-door-open w-6 h-6 mr-2 text-indigo-600"></i>
                        Sala <span class="text-red-500 ml-1">*</span>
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

                {{-- Campo 4: URL de Video --}}
                <x-admin.input-group 
                    name="video_url" 
                    label="URL del Video (YouTube)"
                    :required="false" 
                    icon="fab fa-youtube" {{-- Icono más semántico --}}
                    placeholder="https://www.youtube.com/watch?v=..."
                    :value="old('video_url')" 
                />

                {{-- Campo 5: Descripción --}}
                <div class="md:col-span-2">
                    <x-admin.input-group 
                        name="descripcion" 
                        label="Descripción" 
                        type="textarea"
                        icon="fas fa-file-alt"
                        placeholder="Historia, contexto y detalles de la pieza..."
                        :value="old('descripcion')"
                    />
                </div>
            </div>
        </div>

        {{-- SEGUNDA SECCIÓN: SUBIDA DE ARCHIVO --}}
        <div class="p-6 md:p-8 border-t border-gray-200 mt-6">
            <h2 class="text-xl font-bold text-gray-800 mb-6">Archivos Multimedia</h2>

            {{-- Componente File Input (50MB) --}}
            <x-admin.file-input 
                name="imagen" 
                label="Imagen Principal" 
                accept="image/jpeg,image/png,image/gif,image/svg+xml,image/webp" 
                :required="false" {{-- El controlador dice 'nullable' --}}
                maxSize="50MB"
                helpText="La imagen se usará para la ficha de la pieza y el modal del QR. (Máx 50MB)"
            />
            
            {{-- 
                Información de Ayuda sobre Límites y Formatos de Archivos
            --}}
            <div class="mt-6 p-4 bg-gray-100 border border-gray-200 rounded-lg text-sm text-gray-700">
                <h4 class="font-semibold mb-2">Límites y Formatos de Archivos:</h4>
                <ul class="list-disc list-inside space-y-1">
                    <li><strong>Imagen Principal:</strong> JPG, PNG, WEBP, GIF, SVG (Máx: 50MB)</li>
                    <li><strong>URL de Video:</strong> Debe ser un enlace válido de YouTube (ej. https://www.youtube.com/watch?v=...)</li>
                </ul>
            </div>

        </div>
        
    </x-admin.form-layout>
@endsection

@push('scripts')
    {{-- Carga los scripts compartidos de formularios --}}
    @vite('resources/js/admin/form-scripts.js')
    
    {{-- 
        Script Blade para manejo de ERRORES ESPECÍFICOS de Validación
    --}}
    
    {{-- Error de Nombre Duplicado --}}
    @error('nombre')
        <script>
            window.addEventListener('DOMContentLoaded', (event) => {
                window.openErrorModal(
                    "Error de Duplicado",
                    "El nombre '{{ old('nombre') }}' ya está en uso. Por favor, elige uno diferente.",
                    "{{ route('admin.piezas.index') }}"
                );
            });
        </script>
    @enderror

    {{-- Error de N° Inventario Duplicado --}}
    @error('numero_inventario')
         <script>
            window.addEventListener('DOMContentLoaded', (event) => {
                window.openErrorModal(
                    "Error de Duplicado",
                    "El número de inventario '{{ old('numero_inventario') }}' ya existe. Por favor, coloca otro o déjalo vacío.",
                    "{{ route('admin.piezas.index') }}"
                );
            });
        </script>
    @enderror
@endpush