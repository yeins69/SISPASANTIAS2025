<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

/**
 * Componente Livewire para el Dashboard principal de los Estudiantes.
 *
 * NOTA: La ruta del layout se ajustó para reflejar la estructura de carpetas:
 * resources/views/components/layouts/student.blade.php
 */
class EstudianteDashboard extends Component
{
    // 1. **CORRECCIÓN DE RUTA:**
    // Livewire buscará este layout: resources/views/components/layouts/student.blade.php
    public static $layout = 'components.layouts.student';

    /**
     * Renderiza la vista del componente.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function render()
    {
        // Obtener el nombre del usuario autenticado para el saludo.
        $userName = Auth::check() ? (Auth::user()->nombre ?? 'Estudiante') : 'Invitado';

        // 2. Renderiza la vista Blade estándar de Livewire.
        return view('livewire.estudiante-dashboard', [
            'userName' => $userName,
        ]);
    }
}
