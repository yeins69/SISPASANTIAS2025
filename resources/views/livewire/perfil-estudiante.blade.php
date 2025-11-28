<div class="p-4 sm:p-6 lg:p-8 bg-gray-50 min-h-screen">
<!-- Contenedor principal del perfil con estilos modernos de Tailwind CSS -->
<div class="max-w-4xl mx-auto bg-white shadow-2xl rounded-xl overflow-hidden transform hover:scale-[1.005] transition duration-300">

    <!-- Encabezado -->
    <div class="bg-yellow-500 p-6 sm:p-8">
        <h1 class="text-3xl font-bold text-white">Mi Perfil de Estudiante</h1>
        <p class="text-blue-100 mt-1">Actualiza tu información personal y foto.</p>
    </div>

    <div class="p-6 sm:p-8">
        <!-- Indicador de estado para mensajes (éxito/error) -->
        @if ($message)
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
                class="@if ($isSuccess) bg-green-100 border-green-400 text-green-700 @else bg-red-100 border-red-400 text-red-700 @endif
                        p-4 rounded-lg border mb-6 transition ease-in-out duration-300">
                <p class="font-medium">{{ $message }}</p>
            </div>
        @endif

        <div class="md:flex gap-8">

            <!-- Columna 1: Foto y Subida -->
            <div class="md:w-1/3 flex flex-col items-center border-b md:border-b-0 md:border-r border-gray-100 pb-6 md:pb-0 md:pr-8">
                <h2 class="text-xl font-semibold text-gray-800 mb-4 border-b w-full text-center pb-2">Foto</h2>

                <!-- Contenedor de la Imagen -->
                <div class="w-36 h-36 rounded-full overflow-hidden border-4 border-white shadow-xl mb-4 bg-gray-200 flex items-center justify-center ring-4 ring-blue-200">
                    <img src="{{ $fotoUrl }}" alt="Foto de Perfil"
                        class="object-cover w-full h-full">
                </div>

                <button wire:click="simularSubidaFoto" type="button"
                        class="text-blue-600 border border-blue-600 hover:bg-blue-50 px-5 py-2 rounded-full text-sm font-medium transition duration-150 shadow-md hover:shadow-lg">
                    Simular Subida de Foto
                </button>
                <p class="text-xs text-gray-400 mt-2 text-center">Haz clic para cambiar la imagen (simulado)</p>
            </div>

            <!-- Columna 2: Formulario de Datos -->
            <div class="md:w-2/3 pt-6 md:pt-0">
                <h2 class="text-2xl font-semibold text-gray-800 mb-6">Información Básica</h2>

                <!-- wire:submit.prevent llama al método guardarPerfil del componente PHP -->
                <form wire:submit.prevent="guardarPerfil">

                    <!-- Campo Nombre -->
                    <div class="mb-5">
                        <label for="nombre" class="block text-sm font-medium text-gray-700 mb-1">Nombre Completo</label>
                        <!-- wire:model.live actualiza la propiedad PHP a medida que se escribe -->
                        <input type="text" id="nombre" wire:model.live="nombre"
                            class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-xl shadow-sm focus:ring-blue-500 focus:border-blue-500 transition duration-150 placeholder-gray-400"
                            placeholder="Tu nombre completo">
                        @error('nombre') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <!-- Campo Email -->
                    <div class="mb-5">
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Correo Electrónico</label>
                        <!-- El email es solo de lectura, se carga desde el mount -->
                        <input type="email" id="email" wire:model="email" disabled
                            class="mt-1 block w-full px-4 py-2 border border-gray-200 bg-gray-100 rounded-xl shadow-inner cursor-not-allowed">
                        <p class="mt-1 text-xs text-gray-500">El email no puede ser modificado aquí.</p>
                    </div>

                    <!-- Campo Teléfono -->
                    <div class="mb-5">
                        <label for="telefono" class="block text-sm font-medium text-gray-700 mb-1">Teléfono</label>
                        <input type="tel" id="telefono" wire:model.live="telefono"
                            class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-xl shadow-sm focus:ring-blue-500 focus:border-blue-500 transition duration-150 placeholder-gray-400"
                            placeholder="Ej: 555-123-4567">
                        @error('telefono') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <!-- Campo Biografía/Acerca de Mí -->
                    <div class="mb-6">
                        <label for="bio" class="block text-sm font-medium text-gray-700 mb-1">Acerca de Mí (Bio)</label>
                        <textarea id="bio" wire:model.live="bio" rows="4"
                            class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-xl shadow-sm focus:ring-blue-500 focus:border-blue-500 transition duration-150 placeholder-gray-400"
                            placeholder="Una breve descripción sobre ti y tus intereses."></textarea>
                        @error('bio') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        <p class="mt-1 text-xs text-gray-500">Máximo 1000 caracteres.</p>
                    </div>

                    <!-- Botón de Guardar -->
                    <div class="flex justify-end">
                        <button type="submit"
                                class="px-8 py-3 bg-blue-600 text-white font-bold rounded-full shadow-lg hover:bg-blue-700 transition duration-300 disabled:opacity-50 flex items-center"
                                wire:loading.attr="disabled">
                            <span wire:loading.remove wire:target="guardarPerfil">Guardar Cambios</span>
                            <span wire:loading wire:target="guardarPerfil" class="flex items-center">
                                <i class="fas fa-spinner fa-spin mr-2"></i> Guardando...
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


</div>
