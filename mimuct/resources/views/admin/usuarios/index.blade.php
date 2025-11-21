@extends('layouts.admin')
@section('title', 'Usuarios del Sistema')

@section('content')

    <x-admin.index-layout 
        title="Usuarios del Sistema" 
        routeCreate="admin.usuarios.create" 
        entityName="Usuario">

        {{-- CONTENEDOR DE LA LISTA --}}
        <div class="bg-white shadow-lg rounded-lg border border-gray-200">
            
            {{-- Encabezados de la Tabla --}}
            <div class="hidden md:flex text-xs font-semibold uppercase text-gray-600 bg-gray-50 p-4 rounded-t-lg border-b">
                <div class="w-3/5">Usuario</div>
                <div class="w-2/5 px-4">Rol</div>
                <div class="w-auto min-w-[150px] text-right">Acciones</div>
            </div>

            @forelse($users as $user)
                {{-- Componente de Fila de Contenido --}}
                <x-admin.content-list-item
                    :item="$user"
                    
                    iconClass="fas fa-user-shield"
                    
                    subtitle="{{ $user->email }}"
                >
                    {{-- SLOT Principal: Muestra el Rol como un Badge --}}
                    @php
                        $rolClass = $user->rol == 'Director' ? 'bg-indigo-100 text-indigo-800' : 'bg-gray-100 text-gray-800';
                    @endphp
                    <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full {{ $rolClass }}">
                        {{ ucfirst($user->rol) }}
                    </span>

                    {{-- SLOT de Acciones: Botones Editar y Eliminar --}}
                    <x-slot name="actions">
                        {{-- Botón Editar --}}
                        <a href="{{ route('admin.usuarios.edit', $user) }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-base font-medium text-gray-800 bg-yellow-400 hover:bg-yellow-500 transition">
                            Editar
                        </a>
                        
                        {{-- Lógica para evitar que un usuario se elimine a sí mismo --}}
                        @if(Auth::id() !== $user->id)
                            <x-admin.delete-button 
                                :route="route('admin.usuarios.destroy', $user)" 
                                entity="Usuario" />
                        @else
                            {{-- Si es el usuario actual, deshabilita el botón --}}
                            <span class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-base font-medium text-white bg-red-300 cursor-not-allowed" title="No puedes eliminar tu propia cuenta">
                                Eliminar
                            </span>
                        @endif
                    </x-slot>
                </x-admin.content-list-item>
            @empty
                <div class="p-8 text-center text-base text-gray-500">
                    No hay usuarios registrados.
                </div>
            @endforelse
        </div>
        
        {{-- Enlaces de Paginación --}}
        <div class="mt-8">
            {{ $users->links() }}
        </div>

    </x-admin.index-layout>
@endsection