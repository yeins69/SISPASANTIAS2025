<div class="space-y-8 p-6 bg-white dark:bg-gray-800 rounded-xl shadow-2xl max-w-6xl mx-auto">

<!-- Encabezado de la Página -->
<header class="border-b pb-4 mb-4 border-gray-200 dark:border-gray-700">
    <h2 class="text-3xl font-extrabold text-gray-900 dark:text-white flex items-center">
        <i class="fas fa-building mr-3 text-emerald-600"></i>
        Registro de Empresa de Pasantía
    </h2>
    <p class="mt-2 text-lg text-gray-600 dark:text-gray-400">
        Completa esta sección para formalizar el registro del centro donde realizarás tu pasantía.
    </p>
</header>

<!-- Sección 1: Datos Generales (Estudiante) -->
<section class="space-y-6">
    <h3 class="text-2xl font-bold text-gray-900 dark:text-white border-l-4 border-indigo-500 pl-3">
        1. Datos del Estudiante (Referencia)
    </h3>

    <div class="grid md:grid-cols-3 gap-6 bg-indigo-50 dark:bg-gray-700 p-6 rounded-lg shadow-inner">
        <!-- Nombre -->
        <div class="col-span-1">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nombres</label>
            <input type="text" value="Nicola" disabled class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 shadow-sm opacity-75 cursor-not-allowed">
        </div>

        <!-- Apellidos -->
        <div class="col-span-1">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Apellidos</label>
            <input type="text" value="Nicola" disabled class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 shadow-sm opacity-75 cursor-not-allowed">
        </div>

        <!-- Código del Estudiante -->
        <div class="col-span-1">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Código del Estudiante</label>
            <input type="password" value="********" disabled class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 shadow-sm opacity-75 cursor-not-allowed">
        </div>
    </div>
</section>

<!-- Sección 2: Datos de la Empresa -->
<section class="space-y-6">
    <h3 class="text-2xl font-bold text-gray-900 dark:text-white border-l-4 border-emerald-500 pl-3">
        2. Datos del Centro de Pasantías (Empresa)
    </h3>

    <form wire:submit.prevent="saveCompanyData" class="space-y-6">
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">

            <!-- Nombre de la Empresa -->
            <div>
                <label for="company_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nombre de la Empresa</label>
                <input type="text" id="company_name" placeholder="Name de la empresa" required class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>

            <!-- Departamento -->
            <div>
                <label for="department" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Departamento</label>
                <input type="text" id="department" placeholder="Ej: Lima, Cusco" required class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>

            <!-- Ciudad (City) -->
            <div>
                <label for="city" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Ciudad (City)</label>
                <input type="text" id="city" placeholder="Ej: Miraflores, San Borja" required class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>

            <!-- RUC/NIT -->
            <div>
                <label for="ruc" class="block text-sm font-medium text-gray-700 dark:text-gray-300">RUC/NIT</label>
                <input type="text" id="ruc" placeholder="+000 111 222 333" required class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>

            <!-- Años de Creación -->
            <div>
                <label for="foundation_years" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Años de Creación</label>
                <input type="number" id="foundation_years" placeholder="Ej: 5" required class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>

            <!-- Estado -->
            <div>
                <label for="state" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Estado/Provincia</label>
                <input type="text" id="state" placeholder="Ej: Lima, Puno" required class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>

        </div>

        <!-- Gerente de la Empresa (Fila completa) -->
        <div class="md:col-span-3">
            <label for="manager_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Gerente de la Empresa</label>
            <input type="text" id="manager_name" placeholder="Nombre completo del Gerente o Contacto Principal" required class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        </div>

        <!-- Botón de Envío -->
        <div class="pt-6 border-t border-gray-200 dark:border-gray-700">
            <button type="submit"
                    class="w-full py-3 px-4 bg-blue-500 hover:bg-emerald-700 text-white font-bold rounded-xl shadow-lg
                           transform transition duration-200 ease-in-out hover:scale-[1.005] focus:outline-none focus:ring-4 focus:ring-emerald-500 focus:ring-opacity-50 flex items-center justify-center">
                <i class="fas fa-check-circle mr-2"></i>
                Guardar Cambios y Registrar Empresa
            </button>
        </div>
    </form>
</section>


</div>
