{{-- Esta vista se renderiza dentro del $slot definido en resources/views/layouts/student.blade.php --}}

{{-- Define el título que se mostrará en el encabezado del layout (se usará en el layout maestro) --}}
@section('header_title', 'Dashboard Estudiantil')

<div class="max-w-full mx-auto">
    <div class="bg-white overflow-hidden shadow-2xl rounded-xl">
        <div class="p-8">
            <h2 class="text-3xl font-extrabold text-indigo-700 mb-4 border-b pb-2">Resumen General de Pasantías</h2>

            {{-- Muestra el nombre del usuario inyectado desde el componente PHP --}}
            <p class="text-gray-600 mb-6">Bienvenido/a, {{ $userName ?? 'Estudiante' }}. Utiliza el menú lateral para gestionar tus documentos y progreso de pasantía.</p>

            {{-- Contenedor de Tarjetas de Resumen --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-4">

                {{-- Tarjeta 1: Estado de Empresa (Indigo/Información) --}}
                <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-indigo-600 hover:shadow-xl transition duration-300">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Empresa de Pasantía</p>
                            <p class="text-2xl font-bold text-gray-900 mt-1">Registro Pendiente</p>
                        </div>
                        {{-- Icono de Edificio --}}
                        <svg class="w-8 h-8 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5M9 21h9" /></svg>
                    </div>
                    <div class="mt-4">
                        <!-- CAMBIO 1: Enlace a la ruta de registro de empresa -->
                        <a href="#" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800 transition duration-150">
                            Ir al formulario
                        </a>
                    </div>
                </div>

                {{-- Tarjeta 2: Estado del CV (Rojo/Alerta) --}}
                <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-red-500 hover:shadow-xl transition duration-300">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Documento CV</p>
                            <p class="text-2xl font-bold text-gray-900 mt-1">No Subido</p>
                        </div>
                        {{-- Icono de Documento --}}
                        <svg class="w-8 h-8 text-red-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                    </div>
                    <div class="mt-4">
                        <!-- CAMBIO 2: Enlace funcional a la ruta de subida de CV -->
                        <a href="{{ route('student.cv') }}" class="text-sm font-semibold text-red-600 hover:text-red-800 transition duration-150">
                            Subir CV
                        </a>
                    </div>
                </div>

                {{-- Tarjeta 3: Progreso General (Teal/Neutral) --}}
                <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-teal-500 hover:shadow-xl transition duration-300">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Progreso General</p>
                            <p class="text-2xl font-bold text-gray-900 mt-1">0%</p>
                        </div>
                        {{-- Icono de Reloj / Progreso --}}
                        <svg class="w-8 h-8 text-teal-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                    <div class="mt-4">
                        <div class="w-full bg-gray-200 rounded-full h-2.5">
                            <div class="bg-teal-500 h-2.5 rounded-full" style="width: 0%"></div>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Completa los pasos para avanzar.</p>
                    </div>
                </div>
            </div>

            {{-- Sección de Tareas y Avisos --}}
            <div class="mt-12">
                <h3 class="text-2xl font-semibold text-gray-800 mb-4 border-b pb-2">Próximas Tareas Importantes</h3>

                <ul class="space-y-4">
                    <li class="p-4 bg-yellow-50 border-l-4 border-yellow-500 rounded-lg shadow-sm flex justify-between items-center">
                        <span>1. Registrar los datos de la Empresa.</span>
                        <span class="text-sm text-yellow-700 font-medium">PENDIENTE</span>
                    </li>
                    <li class="p-4 bg-red-50 border-l-4 border-red-500 rounded-lg shadow-sm flex justify-between items-center">
                        <span>2. Subir el Curriculum Vitae (CV) actualizado.</span>
                        <span class="text-sm text-red-700 font-medium">URGENTE</span>
                    </li>
                    <li class="p-4 bg-gray-50 border-l-4 border-gray-400 rounded-lg shadow-sm flex justify-between items-center">
                        <span>3. Esperar la aprobación del Tutor Académico.</span>
                        <span class="text-sm text-gray-600">EN ESPERA</span>
                    </li>
                </ul>
            </div>

            <p class="mt-10 text-sm text-gray-500 italic text-center">Toda la información relevante de tu pasantía se encontrará disponible en este panel y en el menú lateral.</p>
        </div>
    </div>
</div>
