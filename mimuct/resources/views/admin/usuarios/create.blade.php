@extends('layouts.admin')
@section('title', 'Crear Nuevo Usuario')

@push('styles')
    @vite('resources/css/admin/admin-forms.css')
@endpush

@section('content')

    {{-- 1. MODAL DE CONFIRMACIÓN --}}
    <x-admin.confirmation-modal />
    
    {{-- 2. LAYOUT DEL FORMULARIO --}}
    <x-admin.form-layout 
        title="Registrar Nuevo Usuario"
        :routeBack="route('admin.usuarios.index')"
        action="{{ route('admin.usuarios.store') }}"
        method="POST"
        buttonText="Guardar Usuario"
        :hasFiles="false" {{-- Este formulario no sube archivos --}}
    >
        <p class="text-center text-gray-600 pt-8 mb-10 text-lg px-6 md:px-8">
            Completa la información para añadir un nuevo Director o Personal.
        </p>

        {{-- PRIMERA SECCIÓN: DATOS DE ACCESO --}}
        <div class="p-6 md:p-8 bg-gray-50 border-t border-gray-200 shadow-inner rounded-b-lg">
            <h2 class="text-xl font-bold text-gray-800 mb-6">Información de la Cuenta</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-8">
                
                {{-- Campo 1: Nombre --}}
                <x-admin.input-group 
                    name="name" 
                    label="Nombre" 
                    :required="true" 
                    icon="fas fa-user"
                    placeholder="Ej: Juan Pérez"
                    :value="old('name')" 
                />

                {{-- Campo 2: Email --}}
                <x-admin.input-group 
                    name="email" 
                    label="Email" 
                    type="email"
                    :required="true" 
                    icon="fas fa-envelope"
                    placeholder="ejemplo@museo.com"
                    :value="old('email')" 
                />

                {{-- Campo 3: Contraseña --}}
                <x-admin.input-group 
                    name="password" 
                    label="Contraseña" 
                    type="password"
                    :required="true" 
                    icon="fas fa-lock"
                    placeholder="Mínimo 8 caracteres"
                />

                {{-- Campo 4: Confirmar Contraseña --}}
                <x-admin.input-group 
                    name="password_confirmation" 
                    label="Confirmar Contraseña" 
                    type="password"
                    :required="true" 
                    icon="fas fa-lock"
                    placeholder="Repetir la contraseña"
                />

                {{-- Campo 5: Rol (Select) --}}
                <div class="md:col-span-2">
                    <label for="rol" class="flex items-center text-lg font-semibold text-gray-700 mb-2">
                        <i class="fas fa-user-shield w-6 h-6 mr-2 text-indigo-600"></i>
                        Rol <span class="text-red-500 ml-1">*</span>
                    </label>
                    <select name="rol" 
                            id="rol" 
                            required 
                            class="shadow-sm focus:ring-yellow-500 focus:border-yellow-500 block w-full text-base border border-gray-300 rounded-md p-3 @error('rol') border-red-500 @enderror">
                        
                        <option value="Personal" {{ old('rol') == 'Personal' ? 'selected' : '' }}>Personal</option>
                        <option value="Director" {{ old('rol') == 'Director' ? 'selected' : '' }}>Director (Admin)</option>
                    </select>
                    @error('rol')
                        <p class="mt-1 text-sm text-red-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>
        
    </x-admin.form-layout>
@endsection

@push('scripts')
    {{-- Carga el script compartido (Maneja el modal de "Volver" y los errores) --}}
    @vite('resources/js/admin/form-scripts.js')
    
    {{-- 
        Script Blade para manejo de ERRORES ESPECÍFICOS en cada campo.
    --}}
    
    @error('name')
        <script>
            window.addEventListener('DOMContentLoaded', (event) => {
                window.openErrorModal(
                    "Error en el Nombre",
                    "{{ $message }}",
                    "{{ route('admin.usuarios.index') }}"
                );
            });
        </script>
    @enderror

    @error('email')
         <script>
            window.addEventListener('DOMContentLoaded', (event) => {
                window.openErrorModal(
                    "Error en el Email",
                    "{{ $message }}",
                    "{{ route('admin.usuarios.index') }}"
                );
            });
        </script>
    @enderror

    @error('password')
         <script>
            window.addEventListener('DOMContentLoaded', (event) => {
                window.openErrorModal(
                    "Error en la Contraseña",
                    "{{ $message }}",
                    "{{ route('admin.usuarios.index') }}"
                );
            });
        </script>
    @enderror
@endpush