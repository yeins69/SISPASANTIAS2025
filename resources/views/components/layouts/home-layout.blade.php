{{--
    resources/views/components/layouts/home-layout.blade.php
    Diseñado para la página de inicio (visitantes). Incluye navegación superior pública, sin sidebar.
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-gray-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Pasantías' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Estilos personalizados para un header más distintivo, como en tu imagen */
        .nav-link {
            @apply text-gray-700 hover:text-indigo-600 font-medium transition duration-150 px-3 py-2 rounded-lg;
        }
    </style>
</head>
<body class="font-sans antialiased min-h-full">
    <div id="app">

        {{-- Barra de Navegación Superior (Header Público) --}}
        <header class="bg-white shadow-md">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-20">

                    {{-- Logo y Links de Navegación --}}
                    <div class="flex items-center space-x-10">
                        <a href="{{ url('/') }}" class="flex items-center space-x-2 text-xl font-bold text-indigo-700">
                            {{-- Icono de Pasantía (Placeholder) --}}
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.18 0-6.233-.62-9-1.745M16 4V2m-5 2V2m5 10h2m-2 2h2m-4 2h4m-4-8h4m-4-2h4M9 20h6a2 2 0 002-2V8a2 2 0 00-2-2H9a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            <span>Pasantías</span>
                        </a>

                        <nav class="hidden md:flex space-x-4">
                            <a href="#" class="nav-link">Inicio</a>
                            <a href="#" class="nav-link">Matrículas</a>
                            <a href="#" class="nav-link">Funcionamiento</a>
                            <a href="#" class="nav-link">Informacion y conactos</a>
                        </nav>
                    </div>

                    {{-- Botones de Acceso --}}
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-semibold text-indigo-700 border border-indigo-700 rounded-lg hover:bg-indigo-50 transition duration-150">
                            Log In
                        </a>
                        <a href="{{ route('register') }}" class="px-4 py-2 text-sm font-semibold text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 transition duration-150 shadow-md">
                            Sign Up
                        </a>
                    </div>
                </div>
            </div>
        </header>

        {{-- Contenido Principal (Ancho Completo) --}}
        <main>
            {{ $slot }}
        </main>
    </div>
</body>
</html>
