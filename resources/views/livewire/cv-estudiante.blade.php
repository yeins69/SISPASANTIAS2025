<div class="p-4 sm:p-6 lg:p-8 bg-white rounded-xl shadow-lg border border-gray-100">
<div class="max-w-4xl mx-auto">
<h2 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-3 flex items-center">
<i class="fas fa-file-pdf text-red-500 mr-3"></i> Gestión de Currículum Vitae (CV)
</h2>

    <!-- Indicador de estado para mensajes -->
    @if ($message)
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
            class="@if ($isSuccess) bg-green-100 border-green-400 text-green-700 @else bg-blue-100 border-blue-400 text-blue-700 @endif
                    p-4 rounded-xl border mb-6 transition ease-in-out duration-300 shadow-md">
            <p class="font-semibold">{{ $message }}</p>
        </div>
    @endif

    <div class="space-y-8">

        <!-- SECCIÓN 1: CV Actual -->
        <div class="border border-gray-200 p-6 rounded-xl shadow-inner bg-gray-50">
            <h3 class="text-xl font-semibold text-gray-700 mb-4">CV Actual Subido</h3>

            @if ($cvUrl)
                <div class="flex items-center justify-between p-4 bg-white border border-green-300 rounded-lg shadow-md transition duration-150 hover:shadow-lg">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-green-500 text-2xl mr-3"></i>
                        <div>
                            <p class="font-medium text-gray-800">{{ $cvNombreArchivo }}</p>
                            <p class="text-sm text-gray-500">Tu CV está disponible para las empresas.</p>
                        </div>
                    </div>
                    <div class="flex space-x-3">
                        <!-- Botón de Descarga/Vista Previa -->
                        <a href="{{ $cvUrl }}" target="_blank"
                            class="px-4 py-2 text-sm font-medium rounded-full text-blue-600 border border-blue-600 hover:bg-blue-50 transition duration-150 flex items-center">
                            <i class="fas fa-eye mr-2"></i> Ver CV
                        </a>
                        <!-- Botón de Eliminar -->
                        <button wire:click="eliminarCV"
                                wire:confirm="¿Estás seguro de que quieres eliminar este CV?"
                                class="px-4 py-2 text-sm font-medium rounded-full text-red-600 bg-red-100 hover:bg-red-200 transition duration-150 flex items-center">
                            <i class="fas fa-trash-alt mr-2"></i> Eliminar
                        </button>
                    </div>
                </div>
            @else
                <div class="text-center p-6 border-2 border-dashed border-gray-300 rounded-lg bg-gray-100">
                    <i class="fas fa-exclamation-circle text-yellow-500 text-3xl mb-2"></i>
                    <p class="text-gray-600 font-medium">Aún no has subido tu CV.</p>
                    <p class="text-sm text-gray-500">Sube tu CV para poder postular a ofertas.</p>
                </div>
            @endif
        </div>

        <!-- SECCIÓN 2: Subir Nuevo CV -->
        <div class="border border-gray-200 p-6 rounded-xl shadow-lg">
            <h3 class="text-xl font-semibold text-gray-700 mb-4">Subir o Reemplazar CV</h3>

            <!-- Formulario de Subida -->
            <form wire:submit.prevent="subirCV" class="space-y-4">

                <label for="cv-upload" class="block text-sm font-medium text-gray-700 mb-2">
                    Selecciona un archivo PDF (Máx. 5MB)
                </label>

                <!-- Campo de Archivo -->
                <div class="flex items-center space-x-4">
                    <input type="file" id="cv-upload" wire:model="cvFile"
                        class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                    >

                    <!-- Barra de progreso (opcional, solo visible al subir) -->
                    <div x-data="{ isUploading: false, progress: 0 }"
                         x-on:livewire-upload-start="isUploading = true"
                         x-on:livewire-upload-finish="isUploading = false; progress = 100"
                         x-on:livewire-upload-error="isUploading = false"
                         x-on:livewire-upload-progress="progress = $event.detail.progress"
                         class="w-full max-w-xs"
                    >
                        <div x-show="isUploading" class="mt-2 w-full bg-gray-200 rounded-full h-2.5">
                            <div class="bg-blue-500 h-2.5 rounded-full" :style="`width: ${progress}%`"></div>
                        </div>
                    </div>
                </div>

                <!-- Mensajes de Error de Validación -->
                @error('cvFile')
                    <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span>
                @enderror

                <!-- Botón de Subir -->
                <div class="pt-4 flex justify-end">
                    <button type="submit"
                            class="px-8 py-3 bg-blue-700 text-white font-bold rounded-full shadow-lg hover:bg-blue-100 transition duration-300 disabled:opacity-50 flex items-center"
                            wire:loading.attr="disabled"
                            wire:target="cvFile, subirCV"
                    >
                        <span wire:loading.remove wire:target="subirCV, cvFile"><i class="fas fa-upload mr-2"></i> Subir CV</span>
                        <span wire:loading wire:target="subirCV" class="flex items-center">
                            <i class="fas fa-cog fa-spin mr-2"></i> Subiendo...
                        </span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Nota Importante -->
        <p class="text-sm text-gray-500 p-4 bg-yellow-50 rounded-lg border-l-4 border-yellow-400">
            <i class="fas fa-info-circle mr-2"></i>
            Asegúrate de ejecutar `php artisan storage:link` para que los archivos subidos sean accesibles públicamente.
        </p>
    </div>
</div>


</div>
