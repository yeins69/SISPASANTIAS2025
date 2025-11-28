<div class="p-4 sm:p-6 lg:p-8 bg-white rounded-xl shadow-2xl border border-gray-100">
<div class="max-w-6xl mx-auto">
<h2 class="text-3xl font-extrabold text-gray-900 mb-8 border-b-4 border-red-500 pb-2 flex items-center">
<i class="fas fa-briefcase text-red-500 mr-3"></i> Registro de Experiencia (Pasantías)
</h2>

    <!-- Indicador de estado para mensajes -->
    @if ($message)
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
            class="@if ($isSuccess) bg-green-100 border-green-400 text-green-700 @else bg-red-100 border-red-400 text-red-700 @endif
                    p-4 rounded-xl border mb-6 transition ease-in-out duration-300 shadow-md">
            <p class="font-semibold">{{ $message }}</p>
        </div>
    @endif

    <!-- Formulario de Creación/Edición -->
    <div class="mb-10 p-6 border-2 border-dashed border-gray-300 rounded-2xl bg-gray-50 shadow-inner">
        <h3 class="text-xl font-bold text-gray-800 mb-4">
            {{ $editingId ? '✍️ Editar Pasantía' : '➕ Registrar Nueva Pasantía' }}
        </h3>

        <form wire:submit.prevent="guardarPasantia" class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- Campo Empresa -->
            <div>
                <label for="empresa" class="block text-sm font-medium text-gray-700">Nombre de la Empresa</label>
                <input type="text" id="empresa" wire:model="empresa" placeholder="Ej: Google, Banco Nacional..."
                       class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 transition duration-150">
                @error('empresa') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <!-- Campo Cargo -->
            <div>
                <label for="cargo" class="block text-sm font-medium text-gray-700">Cargo / Rol</label>
                <input type="text" id="cargo" wire:model="cargo" placeholder="Ej: Desarrollador Frontend, QA Tester..."
                       class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 transition duration-150">
                @error('cargo') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <!-- Campo Fecha Inicio -->
            <div>
                <label for="fechaInicio" class="block text-sm font-medium text-gray-700">Fecha de Inicio</label>
                <input type="date" id="fechaInicio" wire:model="fechaInicio"
                       class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 transition duration-150">
                @error('fechaInicio') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <!-- Campo Fecha Fin -->
            <div>
                <label for="fechaFin" class="block text-sm font-medium text-gray-700">Fecha de Fin (Dejar vacío si es actual)</label>
                <input type="date" id="fechaFin" wire:model="fechaFin"
                       class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 transition duration-150">
                @error('fechaFin') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <!-- Campo Descripción (ocupa dos columnas) -->
            <div class="md:col-span-2">
                <label for="descripcion" class="block text-sm font-medium text-gray-700">Descripción de Tareas / Logros (Opcional)</label>
                <textarea id="descripcion" wire:model="descripcion" rows="3" placeholder="Describe brevemente tus responsabilidades o lo que aprendiste."
                          class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 transition duration-150"></textarea>
                @error('descripcion') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <!-- Botones de Acción -->
            <div class="md:col-span-2 flex justify-end space-x-4 pt-4">
                @if ($editingId)
                    <button type="button" wire:click="resetForm"
                            class="px-6 py-2 border border-gray-300 text-gray-700 font-medium rounded-full shadow-sm hover:bg-gray-100 transition duration-150">
                        Cancelar Edición
                    </button>
                @endif
                <button type="submit"
                        class="px-8 py-2 bg-red-600 text-white font-bold rounded-full shadow-lg hover:bg-red-700 transition duration-300 disabled:opacity-50 flex items-center"
                        wire:loading.attr="disabled"
                        wire:target="guardarPasantia"
                >
                    <span wire:loading.remove wire:target="guardarPasantia">{{ $editingId ? '💾 Actualizar Pasantía' : '➕ Guardar Pasantía' }}</span>
                    <span wire:loading wire:target="guardarPasantia" class="flex items-center">
                        <i class="fas fa-spinner fa-spin mr-2"></i> Procesando...
                    </span>
                </button>
            </div>
        </form>
    </div>

    <!-- Listado de Pasantías -->
    <h3 class="text-2xl font-bold text-gray-800 mb-6 mt-10">Historial de Pasantías Registradas ({{ count($pasantias) }})</h3>

    @if (empty($pasantias))
        <div class="text-center p-12 border-2 border-dashed border-gray-300 rounded-xl bg-gray-50">
            <i class="fas fa-search-minus text-gray-400 text-4xl mb-4"></i>
            <p class="text-gray-600 font-medium">Aún no hay pasantías registradas.</p>
            <p class="text-sm text-gray-500">Usa el formulario de arriba para añadir tu primera experiencia.</p>
        </div>
    @else
        <div class="space-y-6">
            @foreach ($pasantias as $pasantia)
                <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-200 hover:shadow-xl transition duration-300">
                    <div class="flex justify-between items-start mb-3 border-b pb-2">
                        <div>
                            <h4 class="text-xl font-extrabold text-red-600">{{ $pasantia['empresa'] }}</h4>
                            <p class="text-lg font-semibold text-gray-800">{{ $pasantia['cargo'] }}</p>
                        </div>
                        <div class="flex space-x-2">
                            <button wire:click="editarPasantia({{ $pasantia['id'] }})"
                                    class="p-2 text-blue-600 hover:text-blue-800 transition duration-150 rounded-full hover:bg-blue-50" title="Editar">
                                <i class="fas fa-pencil-alt"></i>
                            </button>
                            <button wire:click="eliminarPasantia({{ $pasantia['id'] }})"
                                    wire:confirm="¿Seguro que quieres eliminar la pasantía en {{ $pasantia['empresa'] }}?"
                                    class="p-2 text-red-600 hover:text-red-800 transition duration-150 rounded-full hover:bg-red-50" title="Eliminar">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    </div>

                    <div class="text-sm text-gray-500 mb-4">
                        <i class="fas fa-calendar-alt mr-2 text-red-500"></i>
                        {{ \Carbon\Carbon::parse($pasantia['fechaInicio'])->format('d M Y') }} -
                        @if ($pasantia['fechaFin'])
                            {{ \Carbon\Carbon::parse($pasantia['fechaFin'])->format('d M Y') }}
                        @else
                            <span class="font-bold text-red-600">Actual</span>
                        @endif
                    </div>

                    @if ($pasantia['descripcion'])
                        <p class="text-gray-700 text-base border-l-4 border-gray-100 pl-3 italic">
                            {{ $pasantia['descripcion'] }}
                        </p>
                    @endif
                </div>
            @endforeach
        </div>

        <!-- Aquí iría la paginación si se usara $this->pasantias->links() -->
    @endif
</div>


</div>
