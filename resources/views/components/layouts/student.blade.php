@props(['title' => 'Dashboard', 'header_title' => 'Dashboard Estudiantil'])

<!DOCTYPE html>

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">

<title>{{ $title }} - Pasantiás Digital</title>

<!-- Font Awesome para íconos (Ej: usado en la vista CV) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLMDJz9a9fO+b3gK8E5M42Fv9G5fK2gA5n6Kz4/3A0b/y+E+4Vl" crossorigin="anonymous" referrerpolicy="no-referrer" />

<!-- Tailwind CSS y JS de la aplicación -->
@vite(['resources/css/app.css', 'resources/js/app.js'])

<!-- Livewire Styles -->
@livewireStyles


</head>
<body class="font-sans antialiased min-h-screen bg-gray-100 dark:bg-gray-900">

{{-- Contenedor Principal: Estructura de layout flexible --}}
<div class="flex flex-col min-h-screen">

    <!-- 1. Título y Encabezado Fijo (Header) -->
    <header class="bg-white shadow-md border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700 p-4 md:p-6 sticky top-0 z-20 w-full">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $header_title }}</h1>
    </header>

    <!-- 2. Contenedor de Contenido: Sidebar + Main Content (Flex Row) -->
    <div class="flex flex-1">

        <!-- SIDEBAR: Navegación Lateral -->
        <aside class="hidden lg:flex flex-col justify-between w-64 bg-white dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700 shadow-xl z-10 sticky top-[72px] h-[calc(100vh-72px)] overflow-y-auto pt-6 px-4">

            <!-- Opciones de Navegación -->
            <nav class="space-y-2">
                <a href="{{('dashboard')}}" class="flex items-center p-3 text-base font-medium text-gray-900 dark:text-white rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition duration-150">
                    <i class="fas fa-chart-line w-5 h-5 text-indigo-500"></i>
                    <span class="ml-3">Dashboard</span>
                </a>
                <a href="#" class="flex items-center p-3 text-base font-medium text-gray-900 dark:text-white rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition duration-150">
                    <i class="fas fa-briefcase w-5 h-5 text-indigo-500"></i>
                    <span class="ml-3">Buscar Pasantías</span>
                </a>
                <a href="{{('cv')}}" class="flex items-center p-3 text-base font-medium text-indigo-600 bg-indigo-50 dark:bg-indigo-900 dark:text-indigo-200 rounded-lg transition duration-150">
                    <i class="fas fa-file-alt w-5 h-5"></i>
                    <span class="ml-3">Mi CV (Activo)</span>
                </a>

                <a href="#" class="flex items-center p-3 text-base font-medium text-gray-900 dark:text-white rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition duration-150">
                    <i class="fas fa-users w-5 h-5 text-indigo-500"></i>
                    <span class="ml-3">Mi Perfil</span>
                </a>
            </nav>

            <!-- Botón de Cerrar Sesión (al final del sidebar) -->
            <div class="py-4 border-t border-gray-200 dark:border-gray-700">
                <!-- Simulación de formulario de Logout de Laravel -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center p-3 text-base font-medium text-red-600 dark:text-red-400 rounded-lg hover:bg-red-50 dark:hover:bg-gray-700 transition duration-150 group">
                        <i class="fas fa-sign-out-alt w-5 h-5 mr-3 group-hover:text-red-700"></i>
                        <span class="truncate">Cerrar Sesión</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- CONTENIDO PRINCIPAL -->
        <main class="flex-1 p-4 md:p-8 w-full max-w-full lg:max-w-[calc(100%-16rem)] mx-auto">
            {{ $slot }}
        </main>

    </div>
    <!-- Fin del Contenedor de Contenido -->

    <!-- 3. Footer Pegado al Final -->
    <footer class="p-4 bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 text-center text-sm text-gray-500 dark:text-gray-400 w-full">
        &copy; {{ date('Y') }} Pasantiás Digital Ogo.
    </footer>
</div>

<!-- Livewire Scripts -->
@livewireScripts


</body>
</html>
