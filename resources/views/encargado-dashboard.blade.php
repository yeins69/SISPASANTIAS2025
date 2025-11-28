<x-layouts.app>
    {{-- Header específico para el Dashboard --}}
    @section('header')
        <nav style="background-color: #0a3757;" class="p-4 text-white shadow-lg">
            <div class="max-w-7xl mx-auto flex justify-between items-center">
                <h1 class="text-xl font-bold">Dashboard de Encargado/Admin</h1>

                {{-- Muestra el nombre del usuario autenticado --}}
                <div class="hidden sm:flex sm:items-center sm:ms-6">
                    <span class="text-white me-4">Bienvenido, {{ Auth::user()->nombre }}</span>
                </div>

                {{-- Botón de Logout --}}
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-lg transition duration-150 shadow-md">
                        Cerrar Sesión
                    </button>
                </form>
            </div>
        </nav>
    @endsection

    {{-- Contenido principal del Dashboard --}}
    @section('content')
        <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                <h2 class="text-2xl font-semibold text-gray-800 mb-6">Lista de Solicitudes Pendientes</h2>

                {{-- Aquí se cargará el componente Livewire de la lista de verificación (asumiendo que está en livewire/lista-verificacion.blade.php) --}}
                @livewire('lista-verificacion')

            </div>
        </div>
    @endsection
</x-layouts.app>
