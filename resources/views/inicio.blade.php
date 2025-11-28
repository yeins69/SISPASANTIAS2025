{{--
    resources/views/inicio.blade.php
    Usa el layout de ancho completo (home-layout) que tiene navegación pública.
    ATENCIÓN: Se ha aplicado el color de fondo exacto #0a3757.
--}}
<x-layouts.home-layout :title="__('Pasantías - Inicio')">

    {{-- Sección Principal / Hero Section --}}
    {{-- Fondo azul marino oscuro: #0a3757 --}}
    <div class="relative bg-[#0a3757] pt-16 pb-24 overflow-hidden lg:pt-24 lg:pb-32 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="lg:grid lg:grid-cols-12 lg:gap-12">
                <div class="col-span-7 flex flex-col justify-center">
                    <h1 class="text-5xl md:text-6xl font-extrabold tracking-tight mb-6 leading-tight">
                        Gestiona tus Pasantías con Eficiencia y Control
                    </h1>
                    {{-- Texto con un color ligeramente más claro para el contraste --}}
                    <p class="mt-4 text-xl text-gray-200 mb-10">
                        Nuestra plataforma digital simplifica todo el proceso de administración de pasantías, desde la matrícula y registro académico hasta la gestión de empresas y la documentación (CV, informes).
                    </p>
                    <div class="mt-6 sm:flex sm:space-x-4 space-y-4 sm:space-y-0">

                        {{-- BOTÓN PRINCIPAL: Login (color de acento) --}}
                        <a href="{{ route('login') ?? '#' }}"
                           class="inline-flex items-center justify-center px-8 py-4 border border-transparent text-base font-semibold rounded-xl shadow-lg text-white bg-teal-500 hover:bg-teal-600 transition duration-300 transform hover:scale-105">
                            Comienza tu Registro Ahora
                        </a>

                        {{-- Botón Secundario: Transparente con borde blanco --}}
                        <a href="#proceso"
                           class="inline-flex items-center justify-center px-8 py-4 border border-white text-base font-semibold rounded-xl text-white bg-transparent hover:bg-white hover:text-[#0a3757] transition duration-300 transform hover:scale-105">
                            Ver Proceso de Pasantía
                        </a>
                    </div>
                </div>
                <div class="col-span-5 mt-16 lg:mt-0 flex justify-center items-center">
                    {{-- Ilustración Placeholder --}}
                    <img class="w-full max-w-lg h-auto rounded-xl shadow-2xl transition duration-500 hover:shadow-teal-500/50"
                         src="https://placehold.co/600x400/ffffff/0a3757?text=Gestion+Digital+Pasantias"
                         alt="Ilustración de herramientas de gestión digital de pasantías">
                </div>
            </div>
        </div>
    </div>

    {{-- Sección de Pasos del Proceso --}}
    <div id="proceso" class="bg-gray-50 py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-extrabold text-center text-gray-900 mb-16">
                El Proceso de Pasantía en 3 Simples Etapas
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10 text-center">

                {{-- Paso 1: Registro y Documentación (Ajustado a color de acento teal) --}}
                <div class="bg-white p-8 rounded-2xl shadow-xl border-t-4 border-teal-500">
                    <div class="h-20 w-20 bg-teal-100 rounded-full mx-auto mb-6 flex items-center justify-center text-teal-700">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a2 2 0 012-2h2a2 2 0 012 2v5m-4 0h4"></path></svg>

                    </div>
                    <h3 class="text-2xl font-semibold mb-3 text-gray-800">1. Matrícula y CV</h3>
                    <p class="text-gray-600">Completa tu registro, sube tu CV actualizado y registra tus datos académicos iniciales.</p>
                </div>

                {{-- Paso 2: Conexión con Empresa (Ajustado a color de acento teal) --}}
                <div class="bg-white p-8 rounded-2xl shadow-xl border-t-4 border-teal-500">
                    <div class="h-20 w-20 bg-teal-100 rounded-full mx-auto mb-6 flex items-center justify-center text-teal-700">
                         <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a2 2 0 012-2h2a2 2 0 012 2v5m-4 0h4"></path></svg>
                    </div>
                    <h3 class="text-2xl font-semibold mb-3 text-gray-800">2. Registro de la Empresa</h3>
                    <p class="text-gray-600">Registra los datos de la empresa donde realizarás tu práctica. El sistema notifica al encargado.</p>
                </div>

                {{-- Paso 3: Seguimiento y Finalización (Ajustado a color de acento teal) --}}
                <div class="bg-white p-8 rounded-2xl shadow-xl border-t-4 border-teal-500">
                    <div class="h-20 w-20 bg-teal-100 rounded-full mx-auto mb-6 flex items-center justify-center text-teal-700">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.914a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    </div>
                    <h3 class="text-2xl font-semibold mb-3 text-gray-800">3. Informes y Cierre</h3>
                    <p class="text-gray-600">Envía tus informes de prácticas y espera la aprobación final para obtener tu registro académico completo.</p>
                </div>

            </div>
        </div>
    </div>

</x-layouts.home-layout>
