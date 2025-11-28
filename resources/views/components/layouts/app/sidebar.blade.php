<!-- resources/views/components/layouts/app/sidebar.blade.php -->
@props(['title' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ? $title . ' - ' : '' }}{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- CDN para Font Awesome (íconos) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <style>
        /* Estilo para la transición del menú lateral en móvil */
        .sidebar-transition {
            transition: transform 0.3s ease-in-out;
        }
        /* Color de fondo que coincide con el de la imagen */
        .sidebar-bg {
            background-color: #f3f4f6; /* Gris muy claro */
        }
        /* Color del marco del contenido que coincide con la imagen */
        .content-frame-color {
            /* Marco exterior oscuro: 20px de padding/margen simulando el marco */
            padding: 20px;
            background-color: #0a3757;
            min-height: 100vh;
        }
        .main-content-area {
            /* Fondo blanco interior donde va el contenido */
            background-color: white;
            min-height: calc(100vh - 40px); /* Ajuste por el padding de 20px arriba y abajo */
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
        }
        /* Ajuste para evitar que el scroll se rompa en Firefox/IE */
        .flex-1.overflow-y-auto {
            overflow: auto;
        }
    </style>
</head>
<body class="font-sans antialiased bg-gray-100">

    <div class="flex min-h-screen">

        <!-- Sidebar (Barra Lateral) -->
        <div id="sidebar" class="sidebar-transition fixed inset-y-0 left-0 z-30 w-64 sidebar-bg text-gray-800 overflow-y-auto transform -translate-x-full md:translate-x-0 md:relative md:shadow-xl flex-shrink-0">

            <div class="p-6 text-2xl font-semibold border-b border-gray-300">
                Menu
            </div>

            <!-- Contenido Principal del Sidebar -->
            <nav class="mt-4 flex flex-col justify-between h-[calc(100%-72px)]">

                <!-- Enlaces Superiores -->
                <div class="space-y-2 px-2">
                    <!-- Usaremos la clase de Tailwind en lugar del componente x-sidebar-link por ahora para evitar el error si no creaste el archivo auxiliar -->
                    <a href="{{('dashboard')}}" class="flex items-center px-4 py-2 text-gray-600 hover:bg-gray-300 hover:text-gray-900 transition duration-150 rounded-lg">
                        <i class="fas fa-home w-5 me-2"></i>
                        Inicio
                    </a>
                    <a href="{{('registro-practicas')}}" class="flex items-center px-4 py-2 text-gray-600 hover:bg-gray-300 hover:text-gray-900 transition duration-150 rounded-lg">
                        <i class="fas fa-file-alt w-5 me-2"></i>
                        Registro de practicas
                    </a>
                    <a href="#" class="flex items-center px-4 py-2 text-gray-600 hover:bg-gray-300 hover:text-gray-900 transition duration-150 rounded-lg">
                        <i class="fas fa-exchange-alt w-5 me-2"></i>
                        Registro Academico
                    </a>
                    <a href="{{('registro-empresa')}}" class="flex items-center px-4 py-2 text-gray-600 hover:bg-gray-300 hover:text-gray-900 transition duration-150 rounded-lg">
                        <i class="fas fa-building w-5 me-2"></i>
                        Registro de la Empresa
                    </a>
                    <a href="{{('cv')}}" class="flex items-center px-4 py-2 text-gray-600 hover:bg-gray-300 hover:text-gray-900 transition duration-150 rounded-lg">
                        <i class="fas fa-chart-line w-5 me-2"></i>
                        CV

                    </a>
                    <a href="{{('perfil')}}" class="flex items-center px-4 py-2 text-gray-600 hover:bg-gray-300 hover:text-gray-900 transition duration-150 rounded-lg">
                        <i class="fas fa-user w-5 me-2"></i>
                        Perfil
                    </a>
                </div>

                <!-- Enlaces Inferiores (Ajustes y Sesión) -->
                <div class="space-y-2 border-t border-gray-300 pt-4 pb-4 px-2">
                    <a href="#" class="flex items-center w-full px-4 py-2 text-gray-600 hover:bg-gray-300 transition duration-150 rounded-lg">
                        <i class="fas fa-cog w-5 me-2"></i>
                        Ajustes
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex items-center w-full px-4 py-2 text-gray-600 hover:bg-gray-300 transition duration-150 rounded-lg">
                            <i class="fas fa-sign-out-alt w-5 me-2"></i>
                            Cerrar Sesion
                        </button>
                    </form>
                </div>
            </nav>
        </div>

        <!-- Main Content Area -->
        <div class="flex-1 overflow-y-auto">

            <!-- Navbar Superior (solo para móvil - opcional) -->
            <header class="flex items-center p-4 bg-white shadow md:hidden">
                <button id="sidebar-toggle" class="text-gray-500 focus:outline-none">
                    <i class="fas fa-bars h-6 w-6"></i>
                </button>
                <h1 class="text-lg font-semibold text-gray-800 ml-4">{{ $title ?? 'Dashboard' }}</h1>
            </header>

            <!-- Contenido Principal (El Slot con el marco oscuro) -->
            <main class="p-6 md:p-8">
                <div class="content-frame-color">
                    <div class="main-content-area">
                        {{-- El slot principal donde se inyectará el contenido de la vista --}}
                        {{ $slot }}
                    </div>
                </div>
            </main>
        </div>
    </div>

    @livewireScripts

    <script>
        // Script para manejar el toggle de la barra lateral en móvil
        document.addEventListener('DOMContentLoaded', () => {
            const sidebar = document.getElementById('sidebar');
            const toggleButton = document.getElementById('sidebar-toggle');

            if (toggleButton) {
                toggleButton.addEventListener('click', () => {
                    sidebar.classList.toggle('-translate-x-full');
                });
            }
        });
    </script>
</body>
</html>
