<div>
    @if (session()->has('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form wire:submit.prevent="submitSolicitud" class="space-y-6">
        <h2 class="text-3xl font-semibold text-gray-800">Nueva Solicitud de Pasantía</h2>
        <p class="text-sm text-gray-500">Estudiante: {{ $estudiante->nombre }} {{ $estudiante->apellido }}</p>

        {{-- Campo 1: Selección de Pasantía --}}
        <div>
            <label for="id_pasantia" class="block text-sm font-medium text-gray-700">Pasantía a la que postula:</label>
            <select wire:model="id_pasantia" id="id_pasantia" class="mt-1 block w-full p-2 border border-gray-300 rounded-md">
                <option value="">-- Seleccione una Oportunidad --</option>
                @foreach ($pasantiasDisponibles as $pasantia)
                    <option value="{{ $pasantia->id }}">{{ $pasantia->cargo }} ({{ $pasantia->empresa->nombre }})</option>
                @endforeach
            </select>
            @error('id_pasantia') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Campo 2: Tipo de Documento --}}
        <div>
            <label for="id_tipo_documento_seleccionado" class="block text-sm font-medium text-gray-700">Tipo de Documento Adjunto:</label>
            <select wire:model="id_tipo_documento_seleccionado" id="id_tipo_documento_seleccionado" class="mt-1 block w-full p-2 border border-gray-300 rounded-md">
                <option value="">-- Seleccione el Tipo --</option>
                @foreach ($tiposDocumento as $tipo)
                    <option value="{{ $tipo->id }}">{{ $tipo->nombre_tipo }}</option>
                @endforeach
            </select>
            @error('id_tipo_documento_seleccionado') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Campo 3: Subida de Archivo --}}
        <div>
            <label for="archivo_documento" class="block text-sm font-medium text-gray-700">Archivo Adjunto (Solo PDF, Max 5MB):</label>
            <input wire:model="archivo_documento" type="file" id="archivo_documento" class="mt-1 block w-full p-2 border border-gray-300 rounded-md">

            {{-- Indicador de progreso de subida (Requiere Alpine.js) --}}
            <div x-data="{ isUploading: false, progress: 0 }"
                 x-on:livewire-upload-start="isUploading = true"
                 x-on:livewire-upload-finish="isUploading = false"
                 x-on:livewire-upload-error="isUploading = false"
                 x-on:livewire-upload-progress="progress = $event.detail.progress">

                <div x-show="isUploading" class="mt-2">
                    <progress max="100" x-bind:value="progress" class="w-full h-2 rounded-full"></progress>
                </div>
            </div>

            @error('archivo_documento') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="w-full bg-blue-600 text-white p-3 rounded-md hover:bg-blue-700 transition duration-150">
            Enviar Solicitud
        </button>
    </form>
</div>
