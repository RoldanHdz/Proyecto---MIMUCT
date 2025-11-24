<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'MIMUCT')</title>

    <link rel="icon" href="{{ asset('favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700;900&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    @vite('resources/css/app.css')
    
    @stack('styles')
</head>

<body class="bg-black text-gray-300 font-sans antialiased flex flex-col min-h-screen">

<div id="app" class="flex flex-col flex-grow">

    <x-public.navigation />

    <main class="flex-grow">
        @yield('content')
    </main>

    <x-public.footer />

</div> 

<x-public.beta-modal />

@vite('resources/js/app.js')

@vite('resources/js/public/components/navigation.js')

@vite('resources/js/public/components/footer.js')


@stack('scripts')

</body>

</html>