@extends('layouts.admin')
@section('title', 'Salas del Museo')

@section('content')

    {{-- Usamos el Layout de Index (para encabezado, título y mensajes de sesión) --}}
    <x-admin.index-layout 
        title="Salas del Museo" 
        routeCreate="admin.salas.create" 
        entityName="Sala">

        {{-- CONTENEDOR DE LA LISTA (Reemplaza la tabla) --}}
        <div class="bg-white shadow-lg rounded-lg border border-gray-200">
            
            {{-- Encabezado Fijo para Desktop --}}
            <div class="hidden md:flex text-xs font-semibold uppercase text-gray-600 bg-gray-50 p-4 rounded-t-lg border-b">
                <div class="w-3/5">Detalle de la Sala</div>
                <div class="w-2/5 px-4">Descripción</div>
                <div class="w-auto min-w-[150px] text-right">Acciones</div>
            </div>

            @forelse($salas as $sala)
                {{-- Componente de Fila de Contenido --}}
                <x-admin.content-list-item
                    :item="$sala"
                    {{-- Ruta de la imagen con un placeholder --}}
                    imagePath="{{ $sala->imagen_url ? asset('storage/' . $sala->imagen_url) : 'https://placehold.co/80x80/0284C7/FFF?text=Sala' }}"
                    {{-- El subtítulo mostrará el ID de la sala --}}
                    subtitle="ID: {{ $sala->id }}"
                >
                    {{-- SLOT Principal: Muestra la descripción --}}
                    <p class="text-gray-500">
                        {{ Str::limit($sala->descripcion, 150) ?? 'N/A' }}
                    </p>

                    {{-- SLOT de Acciones: Botones Editar y Eliminar --}}
                    <x-slot name="actions">
                        {{-- Botón Editar --}}
                        <a href="{{ route('admin.salas.edit', $sala) }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-base font-medium text-gray-800 bg-yellow-400 hover:bg-yellow-500 transition">
                            Editar
                        </a>
                        {{-- Componente de Botón Eliminar --}}
                        <x-admin.delete-button 
                            :route="route('admin.salas.destroy', $sala)" 
                            entity="Sala" />
                    </x-slot>
                </x-admin.content-list-item>
            @empty
                <div class="p-8 text-center text-base text-gray-500">
                    No hay salas registradas todavía.
                </div>
            @endforelse
        </div>
        
        {{-- Enlaces de Paginación --}}
        <div class="mt-8">
            {{ $salas->links() }}
        </div>

    </x-admin.index-layout>
@endsection