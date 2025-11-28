<div class="p-4 sm:p-6 lg:p-8 bg-gray-50 min-h-screen">
<div class="max-w-4xl mx-auto">

    <h1 class="text-4xl font-extrabold text-gray-900 mb-8 border-b-4 border-indigo-500 pb-3">
        <i class="fas fa-id-card-alt mr-3 text-indigo-600"></i> Mi Perfil Administrativo
    </h1>

    <!-- Sección de Información del Perfil -->
    <div class="bg-white rounded-xl shadow-2xl p-6 md:p-10 border border-gray-100 flex flex-col md:flex-row items-start space-y-6 md:space-y-0 md:space-x-10">

        <!-- Foto y Nombre -->
        <div class="flex flex-col items-center w-full md:w-auto">
            <img class="h-32 w-32 rounded-full object-cover ring-4 ring-indigo-200 shadow-md"
                 src="{{ $profileData['fotoUrl'] ?? 'https://placehold.co/150x150/4F46E5/ffffff?text=Perfil' }}"
                 alt="Foto de Perfil">
            <div class="mt-4 text-center">
                <h2 class="text-2xl font-bold text-gray-900">{{ $profileData['nombre'] ?? 'Usuario Desconocido' }}</h2>
                <p class="text-sm text-indigo-600 font-semibold">{{ $profileData['rol'] ?? 'Encargado' }}</p>
            </div>
        </div>

        <!-- Detalles del Encargado -->
        <div class="flex-grow w-full">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 border-l-4 border-gray-100 pl-4">

                <div class="py-2">
                    <p class="text-xs font-medium text-gray-500">Email</p>
                    <p class="text-sm font-semibold text-gray-800">{{ $profileData['email'] ?? 'N/A' }}</p>
                </div>

                <div class="py-2">
                    <p class="text-xs font-medium text-gray-500">Departamento</p>
                    <p class="text-sm font-semibold text-gray-800">{{ $profileData['departamento'] ?? 'N/A' }}</p>
                </div>

                <div class="py-2">
                    <p class="text-xs font-medium text-gray-500">ID de Usuario</p>
                    <p class="text-sm font-semibold text-gray-800 break-all">{{ $this->userId ?? 'N/A' }}</p>
                </div>

                <div class="py-2">
                    <p class="text-xs font-medium text-gray-500">Última Conexión</p>
                    <p class="text-sm font-semibold text-gray-800">{{ $profileData['ultimaConexion'] ?? 'N/A' }}</p>
                </div>
            </div>

            <!-- Botón Clave para Agregar Usuarios por Excel -->
            <button wire:click="openImportModal"
                    class="mt-8 w-full md:w-auto px-6 py-3 bg-indigo-600 text-white font-bold rounded-lg shadow-lg hover:bg-indigo-700 transition duration-300 transform hover:scale-[1.02] flex items-center justify-center">
                <i class="fas fa-file-excel mr-2"></i> Agregar Usuarios Estudiantiles (Excel)
            </button>
        </div>
    </div>

    <!-- NOTA IMPORTANTE: Muestra el userId para referencias de Firestore -->
    <div class="mt-8 p-4 bg-yellow-100 border-l-4 border-yellow-500 text-yellow-800 rounded-lg shadow-inner">
        <p class="font-bold">Ruta de Datos Privados:</p>
        <p class="text-sm">El ID de usuario para tus datos privados es: <code class="bg-yellow-200 text-yellow-900 px-1 py-0.5 rounded">{{ $this->userId }}</code></p>
    </div>


    <!-- Modal de Importación de Usuarios (Estilo Tailwind CSS) -->
    @if ($isModalOpen)
    <div class="fixed inset-0 z-50 overflow-y-auto bg-gray-900 bg-opacity-75 flex items-center justify-center p-4"
         x-data="{ show: @entangle('isModalOpen') }" x-show="show" x-transition>
        <div class="bg-white rounded-xl shadow-3xl max-w-lg w-full p-6" @click.away="closeImportModal()">

            <div class="flex justify-between items-center border-b pb-3 mb-4">
                <h3 class="text-xl font-bold text-gray-800"><i class="fas fa-upload mr-2 text-green-600"></i> Importar Estudiantes por Excel</h3>
                <button type="button" wire:click="closeImportModal" class="text-gray-400 hover:text-gray-600 transition">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <!-- Formulario de Subida -->
            <form wire:submit.prevent="importStudents" class="space-y-6">

                <!-- Guía de Archivo -->
                <div class="bg-blue-50 p-4 rounded-lg border border-blue-200 text-sm text-blue-800">
                    <p class="font-semibold mb-1">Formato requerido del archivo:</p>
                    <p>Asegúrese de que la primera hoja contenga las columnas: **Matrícula**, **Nombre Completo**, **Email**, **Carrera**.</p>
                    <p class="mt-2 text-xs">Nota: La funcionalidad de procesamiento real debe implementarse con una librería de Excel en el backend (ej. PHPSpreadsheet).</p>
                </div>

                <!-- Campo de Archivo -->
                <div class="relative">
                    <label for="excelFile" class="block text-sm font-medium text-gray-700 mb-2">Seleccionar Archivo (.xlsx, .xls)</label>
                    <input type="file" id="excelFile" wire:model="excelFile" accept=".xlsx,.xls"
                            class="block w-full text-sm text-gray-500
                                   file:mr-4 file:py-2 file:px-4
                                   file:rounded-full file:border-0
                                   file:text-sm file:font-semibold
                                   file:bg-indigo-50 file:text-indigo-700
                                   hover:file:bg-indigo-100 cursor-pointer"/>

                    <!-- Indicador de Carga -->
                    @if ($excelFile && !$isProcessing)
                        <p class="mt-2 text-xs text-gray-500">Archivo seleccionado: <span class="font-medium text-gray-700">{{ $excelFile->getClientOriginalName() ?? 'N/A' }}</span></p>
                    @endif

                    @error('excelFile')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Mensaje de Procesamiento/Resultado -->
                @if ($importMessage)
                    <div class="p-3 rounded-lg text-sm
                        @if ($importSuccess) bg-green-100 border border-green-400 text-green-700
                        @else bg-blue-100 border border-blue-400 text-blue-700 @endif">
                        @if ($isProcessing)
                            <i class="fas fa-spinner fa-spin mr-2"></i> {{ $importMessage }}
                        @else
                            <i class="fas fa-info-circle mr-2"></i> {{ $importMessage }}
                        @endif
                    </div>
                @endif

                <!-- Botón de Envío -->
                <div class="flex justify-end space-x-3">
                    <button type="button" wire:click="closeImportModal"
                            class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition">
                        Cancelar
                    </button>
                    <button type="submit"
                            class="px-6 py-2 text-sm font-bold text-white rounded-lg transition
                                   @if ($isProcessing) bg-indigo-400 cursor-not-allowed @else bg-indigo-600 hover:bg-indigo-700 @endif"
                            @if ($isProcessing) disabled @endif>
                        @if ($isProcessing)
                            <i class="fas fa-sync-alt fa-spin mr-2"></i> Importando...
                        @else
                            Iniciar Importación
                        @endif
                    </button>
                </div>
            </form>

        </div>
    </div>
    @endif

</div>


</div>
