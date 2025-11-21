@extends('layouts.admin')

@section('main-extra-classes', 'bg-gray-50') 

@section('title', 'Panel de Administración MIMUCT')

@section('content')
    
    {{-- Cabecera --}}
    <div class="mb-10">
        <h1 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">
            Bienvenido, {{ Auth::user()->name }}
        </h1>
        <p class="mt-2 text-lg leading-8 text-gray-600">
            Aquí tienes un resumen del estado actual del museo.
        </p>
    </div>

    {{-- 1. WIDGETS DE ESTADÍSTICAS (Resumen) --}}
    <h2 class="text-xl font-semibold text-gray-800 mb-4">Resumen del Museo</h2>
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4 mb-12">
        
        {{-- Widget 1: Salas --}}
        <div class="bg-white p-6 rounded-xl shadow-md flex items-center space-x-4 border-l-4 border-blue-500">
            <div class="flex-shrink-0 bg-blue-100 text-blue-600 rounded-full p-3">
                <i class="fas fa-door-open fa-fw fa-lg"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Salas Registradas</p>
                <p class="text-3xl font-bold text-gray-900">{{ $salaCount ?? '0' }}</p>
            </div>
        </div>

        {{-- Widget 2: Piezas --}}
        <div class="bg-white p-6 rounded-xl shadow-md flex items-center space-x-4 border-l-4 border-green-500">
            <div class="flex-shrink-0 bg-green-100 text-green-600 rounded-full p-3">
                <i class="fas fa-qrcode fa-fw fa-lg"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Piezas con QR</p>
                <p class="text-3xl font-bold text-gray-900">{{ $piezaCount ?? '0' }}</p>
            </div>
        </div>

        {{-- Widget 3: Eventos Pendientes --}}
        <div class="bg-white p-6 rounded-xl shadow-md flex items-center space-x-4 border-l-4 border-yellow-500">
            <div class="flex-shrink-0 bg-yellow-100 text-yellow-600 rounded-full p-3">
                <i class="fas fa-calendar-alt fa-fw fa-lg"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Eventos Próximos</p>
                <p class="text-3xl font-bold text-gray-900">{{ $eventosPendientesCount ?? '0' }}</p>
            </div>
        </div>

        {{-- Widget 4: Reportes (Acceso Rápido) --}}
        <div class="bg-white p-6 rounded-xl shadow-md flex flex-col justify-center border-l-4 border-red-500">
            <div class="flex items-center space-x-4">
                <div class="flex-shrink-0 bg-red-100 text-red-600 rounded-full p-3">
                    <i class="fas fa-chart-pie fa-fw fa-lg"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Analítica de Visitas</g>
                    <a href="{{ route('admin.reportes.index') }}" class="text-lg font-semibold text-red-600 hover:text-red-700">
                        Ver Gráficas &rarr;
                    </a>
                </div>
            </div>
        </div>

    </div>

    {{-- 2. MÓDULOS DE GESTIÓN (Tarjetas) --}}
    <h2 class="text-xl font-semibold text-gray-800 mb-4">Módulos de Gestión</h2>
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">

        {{-- Tarjeta Información General --}}
        <x-admin.module-card 
            :route="route('admin.informacion.edit')"
            title="Información General"
            description="Edita la misión, visión y datos de contacto."
            iconClass="fas fa-info-circle"
            colorClass="bg-indigo-100 text-indigo-600" />

        {{-- Tarjeta Salas --}}
        <x-admin.module-card 
            :route="route('admin.salas.index')"
            title="Salas"
            description="Administra las salas del museo."
            iconClass="fas fa-door-open"
            colorClass="bg-blue-100 text-blue-600" />

        {{-- Tarjeta Piezas --}}
        <x-admin.module-card 
            :route="route('admin.piezas.index')"
            title="Piezas"
            description="Gestiona las piezas y su información para los QR."
            iconClass="fas fa-qrcode"
            colorClass="bg-green-100 text-green-600" />

        {{-- Tarjeta Atracciones --}}
        <x-admin.module-card 
            :route="route('admin.atracciones.index')"
            title="Atracciones"
            description="Administra las atracciones turísticas asociadas."
            iconClass="fas fa-map-marked-alt"
            colorClass="bg-purple-100 text-purple-600" />

        {{-- Tarjeta Registro de Visitas --}}
        <x-admin.module-card 
            :route="route('admin.registros.index')"
            title="Registro de Visitas"
            description="Gestiona los registros de entrada y salida."
            iconClass="fas fa-clipboard-list"
            colorClass="bg-teal-100 text-teal-600" />

        {{-- Tarjeta Eventos --}}
        <x-admin.module-card 
            :route="route('admin.eventos.index')"
            title="Eventos"
            description="Gestiona los eventos próximos y realizados."
            iconClass="fas fa-calendar-alt"
            colorClass="bg-yellow-100 text-yellow-600" />

        {{-- Tarjeta Usuarios (Condicional, solo para Director) --}}
        @can('isAdmin')
            <x-admin.module-card 
                :route="route('admin.usuarios.index')"
                title="Usuarios"
                description="Gestiona los administradores y editores."
                iconClass="fas fa-users-cog"
                colorClass="bg-red-100 text-red-600" />
        @endcan

    </div>
@endsection