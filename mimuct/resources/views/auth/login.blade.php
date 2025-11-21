
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Iniciar Sesión - Admin MIMUCT</title>
    
    <link rel="icon" href="{{ asset('favicon.png') }}">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700;900&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" xintegrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    {{-- Carga de CSS (Vite) --}}
    @vite('resources/css/app.css')
    
    <style>
        .font-display {
            font-family: 'Playfair Display', serif;
        }
    </style>
</head>
<body class="bg-gray-50 font-sans antialiased">

    {{-- Contenedor principal para centrar el formulario --}}
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 px-4">
        
        <div class="flex justify-center mb-6">
            <a href="/">
                <img src="{{ asset('images/logos/mimuct_logo.png') }}" alt="Logo MIMUCT" class="h-auto w-48 object-contain">
            </a>
        </div>
        
        <div class="w-full sm:max-w-md px-6 py-8 bg-white shadow-xl overflow-hidden sm:rounded-lg border border-gray-200">

            <h1 class="text-gray-900 text-3xl font-display font-bold text-center mb-6">
                Panel de Administración
            </h1>

            {{-- Mostrar mensaje de estado si existe --}}
            @if (session('status'))
                <div class="mb-4 font-medium text-sm text-green-600">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Email --}}
                <div>
                    <label for="email" class="flex items-center text-base font-semibold text-gray-700 mb-2">
                        <i class="fas fa-envelope w-5 h-5 mr-2 text-indigo-600"></i>
                        Correo Electrónico
                    </label>
                    <input id="email" 
                           class="shadow-sm focus:ring-yellow-500 focus:border-yellow-500 block w-full text-base border-gray-300 rounded-md p-3" 
                           type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
                    
                    @error('email')
                        <p class="mt-2 text-sm text-red-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Contraseña --}}
                <div class="mt-4">
                    <label for="password" class="flex items-center text-base font-semibold text-gray-700 mb-2">
                        <i class="fas fa-lock w-5 h-5 mr-2 text-indigo-600"></i>
                        Contraseña
                    </label>
                    <input id="password" 
                           class="shadow-sm focus:ring-yellow-500 focus:border-yellow-500 block w-full text-base border-gray-300 rounded-md p-3"
                           type="password"
                           name="password"
                           required autocomplete="current-password">
                    
                    @error('password')
                        <p class="mt-2 text-sm text-red-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Recordarme --}}
                <div class="block mt-4">
                    <label for="remember_me" class="inline-flex items-center">
                        <input id="remember_me" type="checkbox" 
                               class="rounded border-gray-300 text-yellow-500 shadow-sm focus:ring-yellow-500" 
                               name="remember">
                        <span class="ms-2 text-sm text-gray-600">Recordarme</span>
                    </label>
                </div>

                {{-- Botón de Iniciar Sesión --}}
                <div class="flex items-center justify-end mt-6">
                    <button type="submit" 
                            class="w-full justify-center inline-flex items-center px-8 py-3 bg-yellow-500 border border-transparent rounded-lg font-bold text-sm text-black uppercase tracking-widest hover:bg-yellow-400 active:bg-yellow-600 focus:outline-none focus:border-yellow-600 focus:ring ring-yellow-300 disabled:opacity-25 transition ease-in-out duration-150 shadow-lg transform hover:scale-[1.02]">
                        Iniciar Sesión
                    </button>
                </div>
            </form>
        </div>
        
        {{-- Enlace para volver al inicio --}}
        <div class="mt-8 text-center">
            <a href="{{ route('home') }}" class="text-sm text-gray-600 hover:text-yellow-600 transition-colors duration-200 font-medium">
                <i class="fas fa-arrow-left mr-2"></i>
                Volver al Sitio Público
            </a>
        </div>
    </div>

    @stack('scripts')
</body>
</html>