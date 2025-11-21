@extends('layouts.admin')
@section('title', 'Gestionar Eventos')

@section('content')

    {{-- Usamos el Layout de Index (Sin cambios) --}}
    <x-admin.index-layout 
        title="Eventos del Museo" 
        routeCreate="admin.eventos.create" 
        entityName="Evento">

        {{-- LISTA DE EVENTOS PENDIENTES --}}
        <h2 class="text-2xl font-semibold mb-3 border-b-2 border-gray-300 pb-2">Próximos Eventos (Pendientes)</h2>
        <div class="bg-white shadow-lg rounded-lg border border-gray-200 mb-8">
            {{-- Encabezado Fijo --}}
            <div class="hidden md:flex text-xs font-semibold uppercase text-gray-600 bg-gray-50 p-4 rounded-t-lg border-b">
                <div class="w-3/5">Detalle del Evento</div>
                <div class="w-2/5 px-4">Descripción</div>
                <div class="w-auto min-w-[200px] text-right">Acciones</div>
            </div>

            @forelse($eventosPendientes as $evento)
                <x-admin.content-list-item
                    :item="$evento"
                    imagePath="{{ $evento->flyer_url ? asset('storage/'. $evento->flyer_url) : 'https://placehold.co/80x80/FBBF24/FFF?text=Flyer' }}"
                    subtitle="Fecha: {{ $evento->fecha_evento->format('d/m/Y') }}"
                >
                    {{-- SLOT Principal (Descripción) --}}
                    <p class="text-gray-500">
                        {{ Str::limit($evento->descripcion, 100) ?? 'N/A' }}
                    </p>

                    {{-- SLOT de Acciones (Con el Toggle Switch) --}}
                    <x-slot name="actions">
                        <label class="switch" title="Visible en la web pública">
                            <input type="checkbox" class="visibility-toggle" 
                                   data-evento-id="{{ $evento->id }}" 
                                   {{ $evento->is_visible ? 'checked' : '' }} 
                                   data-url="{{ route('admin.eventos.toggleVisibility', $evento) }}">
                            <span class="slider round"></span>
                        </label>
                        <a href="{{ route('admin.eventos.edit', $evento) }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-base font-medium text-gray-800 bg-yellow-400 hover:bg-yellow-500 transition">
                            Editar
                        </a>
                        <x-admin.delete-button 
                            :route="route('admin.eventos.destroy', $evento)" 
                            entity="Evento" />
                    </x-slot>
                </x-admin.content-list-item>
            @empty
                <div class="p-8 text-center text-base text-gray-500">
                    No hay eventos pendientes registrados.
                </div>
            @endforelse
        </div>
        {{-- Paginación de Pendientes --}}
        <div class="mt-4 mb-8">
            {{ $eventosPendientes->links('pagination::tailwind') }}
        </div>


        {{-- LISTA DE EVENTOS REALIZADOS --}}
        <h2 class="text-2xl font-semibold mb-3 border-b-2 border-gray-300 pb-2">Historial de Eventos (Realizados)</h2>
        <div class="bg-white shadow-lg rounded-lg border border-gray-200">
            {{-- Encabezado Fijo --}}
            <div class="hidden md:flex text-xs font-semibold uppercase text-gray-600 bg-gray-50 p-4 rounded-t-lg border-b">
                <div class="w-3/5">Detalle del Evento</div>
                <div class="w-2/5 px-4">Descripción</div>
                <div class="w-auto min-w-[200px] text-right">Acciones</div>
            </div>

            @forelse($eventosRealizados as $evento)
                @php
                    $primeraImagen = $evento->imagenes->first();
                    $imagenPath = $primeraImagen ? asset('storage/' . $primeraImagen->imagen_url) : 'https://placehold.co/80x80/6B7280/FFF?text=Galería';
                @endphp

                <x-admin.content-list-item
                    :item="$evento"
                    imagePath="{{ $imagenPath }}"
                    subtitle="Fecha: {{ $evento->fecha_evento->format('d/m/Y') }}"
                >
                    {{-- SLOT Principal (Descripción) --}}
                    <p class="text-gray-500">
                        {{ Str::limit($evento->descripcion, 100) ?? 'N/A' }}
                    </p>

                    {{-- SLOT Badges (Para la galería) --}}
                    <x-slot name="badges">
                        @if($evento->imagenes->isNotEmpty())
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-800 shadow-sm">
                                <i class="fas fa-images mr-2"></i>
                                Galería ({{ $evento->imagenes->count() }})
                            </span>
                        @endif
                    </x-slot>

                    {{-- SLOT de Acciones --}}
                    <x-slot name="actions">
                        <label class="switch" title="Visible en la web pública">
                            <input type="checkbox" class="visibility-toggle" 
                                   data-evento-id="{{ $evento->id }}" 
                                   {{ $evento->is_visible ? 'checked' : '' }} 
                                   data-url="{{ route('admin.eventos.toggleVisibility', $evento) }}">
                            <span class="slider round"></span>
                        </label>
                        <a href="{{ route('admin.eventos.edit', $evento) }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-base font-medium text-gray-800 bg-yellow-400 hover:bg-yellow-500 transition">
                            Editar
                        </a>
                        <x-admin.delete-button 
                            :route="route('admin.eventos.destroy', $evento)" 
                            entity="Evento" />
                    </x-slot>
                </x-admin.content-list-item>
            @empty
                <div class="p-8 text-center text-base text-gray-500">
                    No hay eventos realizados registrados.
                </div>
            @endforelse
        </div>
        {{-- Paginación de Realizados --}}
        <div class="mt-8">
            {{ $eventosRealizados->links('pagination::tailwind') }}
        </div>

    </x-admin.index-layout>
@endsection

@push('styles')
    {{-- Carga los estilos para el Toggle Switch --}}
    @vite('resources/css/admin/admin-components.css')
@endpush

@push('scripts')
    {{-- Carga el JS para el Toggle Switch --}}
    @vite('resources/js/admin/visibility-toggle.js')
@endpush