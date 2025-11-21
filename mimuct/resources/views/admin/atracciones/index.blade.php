@extends('layouts.admin')
@section('title', 'Administrar Atracciones')

@section('content')

    {{-- Layout de Index (Sin cambios) --}}
    <x-admin.index-layout 
        title="Atracciones Turísticas" 
        routeCreate="admin.atracciones.create" 
        entityName="Atracción">

        <div class="bg-white shadow-lg rounded-lg border border-gray-200">
            
            <div class="hidden md:flex text-xs font-semibold uppercase text-gray-600 bg-gray-50 p-4 rounded-t-lg border-b">
                <div class="w-3/5">Detalle Principal</div>
                <div class="w-2/5 px-4">Detalle de Ubicación</div>
                <div class="w-auto min-w-[150px] text-right">Acciones</div>
            </div>

            @forelse($atracciones as $atraccion)
                <x-admin.content-list-item
                    :item="$atraccion"
                    imagePath="{{ $atraccion->imagen_url ? asset('storage/' . $atraccion->imagen_url) : 'https://placehold.co/80x80/94A3B8/FFF?text=IMG' }}"
                    subtitle="{{ $atraccion->sala->nombre ?? 'Sin Sala' }}"
                >
                    <div class="space-y-2 text-sm">
                        <p class="font-medium text-gray-700 truncate">
                            <i class="fas fa-map-marker-alt text-yellow-500 mr-2"></i> 
                            {{ $atraccion->ubicacion ?? 'N/A' }}
                        </p>
                        <p class="text-gray-500">
                            {{ Str::limit($atraccion->descripcion, 100) ?? 'N/A' }}
                        </p>
                    </div>

                    <x-slot name="actions">
                        <a href="{{ route('admin.atracciones.edit', $atraccion) }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-base font-medium text-gray-800 bg-yellow-400 hover:bg-yellow-500 transition">
                            Editar
                        </a>
                        <x-admin.delete-button 
                            :route="route('admin.atracciones.destroy', $atraccion)" 
                            entity="Atracción" />
                    </x-slot>

                </x-admin.content-list-item>
            @empty
                <div class="p-8 text-center text-base text-gray-500">
                    No hay atracciones registradas todavía.
                </div>
            @endforelse
        </div>
        
        {{-- Paginación (Sin cambios) --}}
        <div class="mt-8">
            {{ $atracciones->links() }}
        </div>

    </x-admin.index-layout>
@endsection