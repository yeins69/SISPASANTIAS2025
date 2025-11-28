{{-- resources/views/empresa-page.blade.php --}}

<x-layouts.app>
    <div class="flex">
        {{-- Incluimos el sidebar para la navegación --}}
        @include('estudiante-sidebar')

        <main class="flex-1 p-6">
            <div class="max-w-7xl mx-auto">
                {{-- Inyectamos el componente Livewire de registro de empresa --}}
                @livewire('registro-empresa')
            </div>
        </main>
    </div>
</x-layouts.app>
