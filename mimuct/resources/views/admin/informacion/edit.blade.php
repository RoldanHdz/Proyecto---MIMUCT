@extends('layouts.admin')
@section('title', 'Administrar Información del Museo')

@section('content')

    <x-admin.form-layout 
        title="Administrar Información General"
        :routeBack="route('admin.dashboard')"
        action="{{ route('admin.informacion.update') }}"
        method="PUT"
        buttonText="Guardar Cambios"
        :hasFiles="false" {{-- Este formulario no sube archivos --}}
    >
        {{-- Subtítulo--}}
        <p class="text-center text-gray-600 pt-8 mb-10 text-lg px-6 md:px-8">
            Actualiza aquí los datos principales que se mostrarán en la página pública del museo.
        </p>

        {{-- PRIMERA SECCIÓN: Misión y Visión --}}
        <div class="p-6 md:p-8 bg-gray-50 border-t border-gray-200 shadow-inner rounded-b-lg">
            <h2 class="text-xl font-bold text-gray-800 mb-6">Misión y Visión</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-8">
                
                {{-- Campo Misión --}}
                <x-admin.input-group 
                    name="mision" 
                    label="Misión" 
                    type="textarea"
                    :required="true" 
                    icon="fas fa-bullseye" {{-- Icono semántico --}}
                    placeholder="Describe la misión principal del museo..."
                    :value="old('mision', $informacion->mision)" 
                />

                {{-- Campo Visión --}}
                <x-admin.input-group 
                    name="vision" 
                    label="Visión" 
                    type="textarea"
                    :required="true" 
                    icon="fas fa-eye" {{-- Icono semántico --}}
                    placeholder="Describe la visión a futuro del museo..."
                    :value="old('vision', $informacion->vision)" 
                />
            </div>
        </div>
        
        {{-- SEGUNDA SECCIÓN: Datos de Contacto --}}
        <div class="p-6 md:p-8 border-t border-gray-200 mt-6">
            <h2 class="text-xl font-bold text-gray-800 mb-6">Datos de Contacto y Ubicación</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-8">

                {{-- Campo Dirección --}}
                <div class="md:col-span-2"> {{-- Ocupa 2 columnas --}}
                    <x-admin.input-group 
                        name="direccion" 
                        label="Dirección" 
                        icon="fas fa-map-marker-alt"
                        placeholder="Ej: Av. Reforma num. 47-A, Colonia Centro..."
                        :value="old('direccion', $informacion->direccion)"
                    />
                </div>
                
                {{-- Campo Teléfono --}}
                <x-admin.input-group 
                    name="telefono" 
                    label="Teléfono" 
                    icon="fas fa-phone-alt"
                    placeholder="Ej: +52 231 123 4567"
                    :value="old('telefono', $informacion->telefono)"
                />

                {{-- Campo Horario --}}
                <x-admin.input-group 
                    name="horario" 
                    label="Horario" 
                    icon="fas fa-clock"
                    placeholder="Ej: Martes a Domingo de 10:00 a 18:00 hrs"
                    :value="old('horario', $informacion->horario)"
                />
            </div>
        </div>
        
    </x-admin.form-layout>
@endsection