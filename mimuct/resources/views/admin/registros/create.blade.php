@extends('layouts.admin')
@section('title', 'Registrar Nueva Visita')

@push('styles')
    @vite('resources/css/admin/admin-forms.css')
    @vite('resources/css/admin/registros-form.css')
@endpush

@section('content')

    {{-- 1. MODAL DE CONFIRMACIÓN --}}
    <x-admin.confirmation-modal />
    
    {{-- 2. LAYOUT DEL FORMULARIO  --}}
    <x-admin.form-layout 
        title="Registrar Nueva Visita"
        :routeBack="route('admin.registros.index')"
        action="{{ route('admin.registros.store') }}"
        method="POST"
        buttonText="Iniciar Recorrido"
        hasFiles="true"
    >
        <p class="text-center text-gray-600 pt-8 mb-10 text-lg px-6 md:px-8">
            Completa la información del grupo de visitantes.
        </p>

        {{-- SECCIÓN 1: DETALLES DEL GRUPO --}}
        <div class="p-6 md:p-8 bg-gray-50 border-t border-gray-200 shadow-inner rounded-b-lg">
            <h2 class="text-xl font-bold text-gray-800 mb-6">Detalles del Grupo</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-8">
                
                {{-- Total Visitantes (Calculado) --}}
                <div class="md:col-span-2">
                    <x-admin.input-group 
                        name="total_visitantes" 
                        label="Número Total de Visitantes" 
                        type="number"
                        :required="true" 
                        icon="fas fa-users"
                        :value="old('total_visitantes', 0)" 
                        :readonly="true" {{-- Es readonly --}}
                    >
                        <x-slot name="help">
                            Este campo se calcula automáticamente sumando Adultos y Menores.
                        </x-slot>
                    </x-admin.input-group>
                </div>

                {{-- Adultos --}}
                <x-admin.input-group 
                    name="adultos" 
                    label="Número de Adultos (18+)" 
                    type="number"
                    :required="true" 
                    icon="fas fa-user-tie"
                    :value="old('adultos')" {{-- CAMBIO: 'value' ya no tiene 0 por defecto --}}
                    placeholder="0" {{-- CAMBIO: '0' ahora es el placeholder --}}
                />

                {{-- Menores --}}
                <x-admin.input-group 
                    name="menores_edad" 
                    label="Número de Menores" 
                    type="number"
                    :required="true" 
                    icon="fas fa-child"
                    :value="old('menores_edad')" {{-- CAMBIO --}}
                    placeholder="0" {{-- CAMBIO --}}
                />

                {{-- Hombres --}}
                <x-admin.input-group 
                    name="hombres" 
                    label="Número de Hombres" 
                    type="number"
                    :required="true" 
                    icon="fas fa-mars"
                    :value="old('hombres')" {{-- CAMBIO --}}
                    placeholder="0" {{-- CAMBIO --}}
                />

                {{-- Mujeres --}}
                <x-admin.input-group 
                    name="mujeres" 
                    label="Número de Mujeres" 
                    type="number"
                    :required="true" 
                    icon="fas fa-venus"
                    :value="old('mujeres')" {{-- CAMBIO --}}
                    placeholder="0" {{-- CAMBIO --}}
                />

                {{-- Indicador de Suma de Género (Controlado por JS) --}}
                <div id="gender-sum-indicator" class="md:col-span-2 mt-2 text-sm text-center p-3 rounded-md">
                    {{-- El JS llenará esto --}}
                </div>
            </div>
        </div>

        {{-- SECCIÓN 2: INFORMACIÓN ADICIONAL --}}
        <div class="p-6 md:p-8 border-t border-gray-200 mt-6">
            <h2 class="text-xl font-bold text-gray-800 mb-6">Información Adicional</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-8">

                {{-- Procedencias --}}
                <div class="md:col-span-2">
                    <label class="flex items-center text-lg font-semibold text-gray-700 mb-2">
                        <i class="fas fa-map-pin w-6 h-6 mr-2 text-indigo-600"></i>
                        Lugar(es) de Procedencia <span class="text-red-500 ml-1">*</span>
                    </label>
                    
                    <div id="procedencias-container" class="space-y-3">
                        {{-- Restaurar 'old' procedencias --}}
                        @php $oldProcedencias = old('procedencia', ['']); @endphp
                        @foreach($oldProcedencias as $index => $oldProcedencia)
                        <div class="procedencia-item flex items-center gap-3">
                            <select name="procedencia[]" class="procedencia-select shadow-sm focus:ring-yellow-500 focus:border-yellow-500 block w-full text-base border border-gray-300 rounded-md p-3" required>
                                <option value="">-- Seleccione una opción --</option>
                                @foreach($estados as $estado)
                                    <option value="{{ $estado }}" {{ $oldProcedencia == $estado ? 'selected' : '' }}>{{ $estado }}</option>
                                @endforeach
                            </select>
                            @if($index > 0) {{-- No se puede borrar el primero --}}
                                <button type="button" class="remove-procedencia-btn inline-flex items-center justify-center p-2 bg-red-600 border border-transparent rounded-full shadow-sm text-white hover:bg-red-700 h-10 w-10 flex-shrink-0">
                                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 12h-15" /></svg>
                                </button>
                            @endif
                        </div>
                        @endforeach
                    </div>
                    
                    <button type="button" id="add-procedencia-btn" class="mt-3 inline-flex items-center px-4 py-2 bg-blue-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-600 active:bg-blue-700">
                        + Agregar otro lugar
                    </button>
                    
                    {{-- Plantilla para JS --}}
                    <template id="procedencia-template">
                        <div class="procedencia-item flex items-center gap-3">
                            <select name="procedencia[]" class="procedencia-select shadow-sm focus:ring-yellow-500 focus:border-yellow-500 block w-full text-base border border-gray-300 rounded-md p-3" required>
                                <option value="">-- Seleccione una opción --</option>
                                @foreach($estados as $estado)
                                    <option value="{{ $estado }}">{{ $estado }}</option>
                                @endforeach
                            </select>
                            <button type="button" class="remove-procedencia-btn inline-flex items-center justify-center p-2 bg-red-600 border border-transparent rounded-full shadow-sm text-white hover:bg-red-700 h-10 w-10 flex-shrink-0">
                                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 12h-15" /></svg>
                            </button>
                        </div>
                    </template>
                </div>

                {{-- Cámara Web --}}
                <div class="md:col-span-2">
                    <label class="flex items-center text-lg font-semibold text-gray-700 mb-4">
                        <i class="fas fa-camera w-6 h-6 mr-2 text-indigo-600"></i>
                        Fotografía de Evidencia (Opcional)
                    </label>
                
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div id="webcam-box" class="file-upload-box md:col-start-2 border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:border-yellow-500 transition duration-200 flex flex-col items-center justify-between min-h-[250px] cursor-pointer">
                            
                            {{-- 1. Placeholder --}}
                            <div id="webcam-placeholder" class="flex flex-col items-center justify-center flex-grow w-full">
                                <i class="fas fa-camera-retro h-12 w-12 text-gray-400"></i>
                                <p class="mt-2 text-sm text-gray-600">Activar Cámara</p>
                            </div>
                            
                            {{-- 2. Video en vivo --}}
                            <video id="webcam-preview" autoplay playsinline class="hidden w-full rounded-lg mb-2" style="transform: scaleX(-1);"></video>
                            
                            {{-- 3. Foto tomada --}}
                            <img id="snapshot-preview" src="#" alt="Vista previa foto" class="hidden w-full max-h-48 object-contain mb-2 rounded">
                            
                            {{-- 4. Botones de acción --}}
                            <button type="button" id="take-snapshot-btn" class="hidden action-button load">Tomar Foto</button>
                            <button type="button" id="clear-snapshot-btn" class="hidden action-button change">Tomar Otra</button>
                            
                            {{-- 5. Elementos invisibles --}}
                            <canvas id="webcam-canvas" class="hidden"></canvas>
                            <input type="file" name="foto" id="camera-input" class="hidden" accept="image/jpeg">
                        </div>
                    </div>
                </div>

            </div>
        </div>
        
    </x-admin.form-layout>
@endsection

@push('scripts')
    {{-- Carga el script compartido para formularios --}}
    @vite('resources/js/admin/form-scripts.js')
    
    {{-- Carga el script específico de la vista con todas las acciones --}}
    @vite('resources/js/admin/pages/registros-form.js')
    
    {{-- Manejo de Errores de Suma --}}
    @if ($errors->has('hombres') || $errors->has('adultos'))
        <script>
            window.addEventListener('DOMContentLoaded', (event) => {
                window.openErrorModal(
                    "Error de Conteo",
                    "La suma de 'Adultos y Menores' o 'Hombres y Mujeres' no coincide con el total de visitantes. Por favor, verifica las cifras.",
                    "{{ route('admin.registros.index') }}"
                );
            });
        </script>
    @endif
@endpush