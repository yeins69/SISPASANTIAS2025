<!--
    Componente Blade simple 'x-nav-link' para estilizar los enlaces de navegación.
-->
@props(['href', 'active' => false])

@php
    // Definición de clases Tailwind para el estilo del enlace
    $classes = ($active ?? false)
                ? 'flex items-center px-4 py-2 text-sm font-medium rounded-lg transition duration-150 ease-in-out bg-indigo-100 text-indigo-700 dark:bg-indigo-900 dark:text-indigo-200'
                : 'flex items-center px-4 py-2 text-sm font-medium rounded-lg transition duration-150 ease-in-out text-gray-600 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white';
@endphp

<a {{ $attributes->merge(['href' => $href, 'class' => $classes]) }}>
    {{ $slot }}
</a>
