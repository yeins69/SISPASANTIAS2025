{{--
    resources/views/components/layouts/guest-layout.blade.php
    Este layout es específico para páginas de 'invitado' (guest):
    Login, Register, Forgot Password, etc.
    Contiene la estructura HTML base y expone el $slot para el contenido del formulario.
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? config('app.name', 'Acceso') }}</title>

    <!-- Carga de Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Definir el color corporativo para facilitar su uso */
        :root {
            --color-primary: #0a3757; /* Azul Marino Oscuro */
            --color-accent: #10b981; /* Teal 500 para acentos */
        }

        /* Aplicar una fuente profesional */
        body {
            font-family: 'Inter', sans-serif;
        }

        /* Estilo para el fondo del login */
        .auth-bg {
            background-color: #f3f4f6; /* Un gris claro para el fondo */
        }
    </style>

    <!-- Enlace a la fuente Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">
</head>
<body class="auth-bg antialiased h-full">
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">

        <div class="mb-8">
            {{-- Logo de la aplicación --}}
            <a href="/" class="text-4xl font-extrabold text-[--color-primary] transition duration-300 hover:text-teal-600">
                PASANTÍAS <span class="text-teal-500">DIGITAL</span>
            </a>
        </div>

        {{-- EL CONTENEDOR PRINCIPAL DEL FORMULARIO --}}
        <div class="w-full sm:max-w-lg mt-6 px-8 py-10 bg-white shadow-2xl overflow-hidden sm:rounded-xl border-t-8 border-[--color-primary]">
            {{-- ESTE ES EL $SLOT QUE RECIBE EL CONTENIDO DE LOGIN.BLADE.PHP --}}
            {{ $slot }}
        </div>
    </div>
</body>
</html>
