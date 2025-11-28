{{-- La vista EstudianteDashboard se inyecta en el $slot del layout maestro (layouts.student) --}}

    {{-- Usamos @section('header_title') para personalizar el título del encabezado en layouts.student --}}
    @section('header_title', 'Dashboard Estudiante')

    <div class="max-w-full mx-auto">
        <div class="bg-white overflow-hidden shadow-2xl rounded-xl">
            <div class="p-8">
                <h2 class="text-3xl font-extrabold text-indigo-700 mb-4 border-b pb-2">Resumen General de Pasantías</h2>

                {{-- La variable $userName debe ser pasada desde el componente Livewire --}}
                <p class="text-gray-600 mb-6">Bienvenido/a, {{ $userName ?? 'Estudiante' }}. Utiliza el menú lateral para gestionar tus documentos y progreso de pasantía.</p>

                {{-- Tarjetas de resumen --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-4">

                    {{-- Tarjeta 1: Estado de Empresa (Azul Oscuro/Indigo) --}}
                    <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-indigo-600 hover:shadow-xl transition duration-300">
                        <div class="flex items-center">
                            <svg class="w-8 h-8 text-indigo-600 mr-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5M9 21h9" /></svg>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Empresa de Pasantía</p>
                                <p class="text-2xl font-bold text-gray-900">Registro Pendiente</p>
                            </div>
                        </div>
                    </div>

                    {{-- Tarjeta 2: Estado del CV (Rojo/Alerta) --}}
                    <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-red-500 hover:shadow-xl transition duration-300">
                        <div class="flex items-center">
                            <svg class="w-8 h-8 text-red-500 mr-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Documento CV</p>
                                <p class="text-2xl font-bold text-gray-900">No Subido</p>
                            </div>
                        </div>
                    </div>

                    {{-- Tarjeta 3: Progreso (Verde/Éxito) --}}
                    <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-teal-500 hover:shadow-xl transition duration-300">
                        <div class="flex items-center">
                            <svg class="w-8 h-8 text-teal-500 mr-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Progreso</p>
                                <p class="text-2xl font-bold text-gray-900">0%</p>
                            </div>
                        </div>
                    </div>
                </div>

                <p class="mt-8 text-sm text-gray-500 italic">Recuerda: El proceso de pasantía comienza con el **Registro de la Empresa** y la subida de tu **CV**.</p>
            </div>
        </div>
    </div>
