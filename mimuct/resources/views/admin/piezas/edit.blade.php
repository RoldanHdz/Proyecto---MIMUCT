@extends('layouts.admin')
@section('title', 'Editar Pieza')

@push('styles')
    @vite('resources/css/admin/admin-forms.css')
@endpush

@section('content')

    {{-- 1. MODAL DE CONFIRMACIÓN --}}
    <x-admin.confirmation-modal />
    
    {{-- 2. LAYOUT DEL FORMULARIO --}}
    <x-admin.form-layout 
        title="Editar Pieza: {{ $pieza->nombre }}"
        :routeBack="route('admin.piezas.index')"
        action="{{ route('admin.piezas.update', $pieza) }}"
        method="PUT"
        buttonText="Actualizar Pieza"
        hasFiles="true"
    >
        <p class="text-center text-gray-600 pt-8 mb-10 text-lg px-6 md:px-8">
            Modifica la información de la pieza.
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
                    :value="old('nombre', $pieza->nombre)" 
                />

                {{-- Campo 2: Número de Inventario (Deshabilitado) --}}
                <x-admin.input-group 
                    name="numero_inventario" 
                    label="Número de Inventario (No editable)"
                    :required="false" 
                    icon="fas fa-barcode"
                    :value="$pieza->numero_inventario" 
                    :disabled="true" 
                    :readonly="true"
                >
                    <x-slot name="help">
                        El número de inventario no se puede modificar.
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
                        
                        <option value="">-- Seleccione una sala --</option>
                        @foreach($salas as $sala)
                            <option value="{{ $sala->id }}" {{ old('sala_id', $pieza->sala_id) == $sala->id ? 'selected' : '' }}>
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
                    icon="fab fa-youtube"
                    placeholder="https://www.youtube.com/watch?v=..."
                    :value="old('video_url', $pieza->video_url)" 
                />

                {{-- Campo 5: Descripción --}}
                <div class="md:col-span-2">
                    <x-admin.input-group 
                        name="descripcion" 
                        label="Descripción" 
                        type="textarea"
                        icon="fas fa-file-alt"
                        placeholder="Historia, contexto y detalles de la pieza..."
                        :value="old('descripcion', $pieza->descripcion)"
                    />
                </div>
            </div>
        </div>

        {{-- SEGUNDA SECCIÓN: SUBIDA DE ARCHIVO --}}
        <div class="p-6 md:p-8 border-t border-gray-200 mt-6">
            <h2 class="text-xl font-bold text-gray-800 mb-6">Archivos Multimedia</h2>

            {{-- Componente File Input (con imagen existente) --}}
            <x-admin.file-input 
                name="imagen" 
                label="Imagen Principal (Opcional: cargar una nueva para reemplazar)" 
                accept="image/jpeg,image/png,image/gif,image/svg+xml,image/webp" 
                :required="false" {{-- No es requerido al editar --}}
                maxSize="50MB"
                helpText="La imagen se usará para la ficha de la pieza y el modal del QR. (Máx 50MB)"
                :currentUrl="$pieza->imagen_url ? asset('storage/' . $pieza->imagen_url) : null" {{-- Pasa la imagen existente --}}
            />
            
            {{-- Leyenda de Formatos y Límites --}}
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
    {{-- Carga el script universal para formularios --}}
    @vite('resources/js/admin/form-scripts.js')
    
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
@endpush