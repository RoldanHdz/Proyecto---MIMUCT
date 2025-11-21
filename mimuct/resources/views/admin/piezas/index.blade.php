@extends('layouts.admin')
@section('title', 'Administrar Piezas')

@section('content')

    {{-- Layout de Index--}}
    <x-admin.index-layout 
        title="Piezas del Museo" 
        routeCreate="admin.piezas.create" 
        entityName="Pieza">

        {{-- CONTENEDOR DE LA LISTA --}}
        <div class="bg-white shadow-lg rounded-lg border border-gray-200">
            
            {{-- Encabezados de la Lista --}}
            <div class="hidden md:flex text-xs font-semibold uppercase text-gray-600 bg-gray-50 p-4 rounded-t-lg border-b">
                <div class="w-3/5">Detalle de la Pieza</div>
                <div class="w-2/5 px-4">Descripción / Media</div>
                <div class="w-auto min-w-[220px] text-right">Acciones</div> {{-- Ancho ajustado --}}
            </div>

            @forelse($piezas as $pieza)
                <x-admin.content-list-item
                    :item="$pieza"
                    imagePath="{{ $pieza->imagen_url ? asset('storage/' . $pieza->imagen_url) : 'https://placehold.co/80x80/16A34A/FFF?text=Pieza' }}"
                    subtitle="N° Inventario: {{ $pieza->numero_inventario }}"
                >
                    {{-- SLOT Principal (Datos Adicionales) --}}
                    <div class="space-y-2 text-sm">
                        <p class="font-medium text-gray-700">
                            <i class="fas fa-door-open text-indigo-500 mr-2"></i>
                            {{ $pieza->sala->nombre ?? 'Sin sala' }}
                        </p>
                        <p class="text-gray-500">
                            {{ Str::limit($pieza->descripcion, 100) ?? 'N/A' }}
                        </p>
                        @if($pieza->video_url)
                            <a href="{{ $pieza->video_url }}" target="_blank" class="text-blue-600 hover:text-blue-800 hover:underline">
                                <i class="fab fa-youtube mr-1"></i> Ver Video
                            </a>
                        @endif
                    </div>

                    {{-- SLOT de Acciones (Con QR y Toggle Switch) --}}
                    <x-slot name="actions">
                        {{-- Botón QR --}}
                        <button type="button" 
                                class="inline-flex items-center p-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-teal-500 hover:bg-teal-600" 
                                title="Ver Código QR"
                                onclick="showQrModal('{{ route('admin.piezas.qr', $pieza) }}', '{{ $pieza->numero_inventario }}', '{{ e($pieza->nombre) }}')">
                            <i class="fas fa-qrcode fa-fw"></i>
                        </button>
                        {{-- Toggle Switch --}}
                        <label class="switch" title="Visible en la web pública">
                            <input type="checkbox" class="visibility-toggle" 
                                   data-url="{{ route('admin.piezas.toggleVisibility', $pieza) }}"
                                   {{ $pieza->is_visible ? 'checked' : '' }}>
                            <span class="slider round"></span>
                        </label>
                        {{-- Botón Editar --}}
                        <a href="{{ route('admin.piezas.edit', $pieza) }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-base font-medium text-gray-800 bg-yellow-400 hover:bg-yellow-500 transition">
                            Editar
                        </a>
                        {{-- Botón Borrar --}}
                        <x-admin.delete-button 
                            :route="route('admin.piezas.destroy', $pieza)" 
                            entity="Pieza" />
                    </x-slot>
                </x-admin.content-list-item>
            @empty
                <div class="p-8 text-center text-base text-gray-500">
                    No hay piezas registradas todavía.
                </div>
            @endforelse
        </div>
        
        {{-- Enlaces de Paginación --}}
        <div class="mt-8">
            {{ $piezas->links() }}
        </div>

    </x-admin.index-layout>

    {{-- Modal del QR --}}
    <x-admin.qr-modal />
@endsection

@push('styles')
    {{-- Carga los estilos para el Toggle Switch y el Modal QR --}}
    @vite('resources/css/admin/admin-components.css')
@endpush

@push('scripts')
    {{-- Librería para descargar el QR como PNG --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

    {{-- Carga el JS para el Toggle Switch --}}
    @vite('resources/js/admin/visibility-toggle.js')

    {{-- Carga el JS para el Modal QR --}}
    @vite('resources/js/admin/pages/piezas-index.js')
@endpush