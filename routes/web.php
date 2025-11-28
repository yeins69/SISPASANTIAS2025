<?php

// --- Importaciones de Componentes Livewire ---
use App\Livewire\Auth\Login;
use App\Livewire\FormularioSolicitud;
use App\Livewire\ListaVerificacion;
use App\Livewire\EstudianteDashboard;
use App\Livewire\RegistroEmpresa;
use App\Livewire\CVEstudiante;
use App\Livewire\PerfilEstudiante;
use App\Livewire\RegistroPasantias;
use App\Livewire\PerfilEncargado;
// Importar el componente Livewire

// --- Importaciones de Componentes de Configuración ---
use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use App\Livewire\Settings\TwoFactor;

// --- Importaciones de Laravel ---
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Laravel\Fortify\Features;

// 1. RUTA DE INICIO (Página Informativa)
Route::view('/', 'inicio')->name('home');

// 2. RUTA EXPLÍCITA DE LOGIN
Route::get('/login', Login::class)->name('login');

// 3. RUTAS PROTEGIDAS Y REDIRECCIÓN POR ROL
Route::middleware(['auth:web'])->group(function () {

    // Redirección del Dashboard Principal (Ruta después de un login exitoso)
    Route::get('/dashboard', function () {
        $user = Auth::user();
        if ($user->id_rol === 1) { // Rol de Estudiante
            return redirect()->route('student.dashboard'); // Redirección corregida
        } elseif ($user->id_rol === 2) { // Rol de Encargado
            return redirect()->route('encargado.dashboard');
        }
        return redirect('/logout');
    })->name('dashboard');

    // =========================================================
    // --- RUTAS DEL ESTUDIANTE (id_rol === 1) ---
    // =========================================================

    // Dashboard Estudiante
    Route::get('/estudiante/dashboard', EstudianteDashboard::class)
        ->middleware(['auth', 'verified'])
        ->name('student.dashboard'); // <-- NOMBRE ESTANDARIZADO


    Route::get('/estudiante/registro-empresa', RegistroEmpresa::class)->name('estudiante.registro-empresa');

    Route::get('/estudiante/perfil', App\Livewire\PerfilEstudiante::class)->name('student.perfil');

    // 1. REGISTRO DE LA EMPRESA
    Route::get('/estudiante/registro-empresa', RegistroEmpresa::class)->name('student.registro_empresa');




    // 2. REGISTRO DE PRÁCTICAS
    Route::get('/estudiante/registro-practicas', ListaVerificacion::class)->name('student.practicas');

    // 3. REGISTRO ACADÉMICO
    Route::get('/estudiante/registro-academico', FormularioSolicitud::class)->name('student.academico');

    // 4. CV DEL ESTUDIANTE
    Route::get('/estudiante/cv', CvEstudiante::class)->name('student.cv');

    // Ruta para Ver/Descargar el CV actual
    Route::get('/estudiante/view-cv', function () {
        return response('Simulacro de descarga del CV', 200);
    })->name('student.view_cv');

    // =========================================================
    // --- RUTAS DEL ENCARGADO (id_rol === 2) ---
    // =========================================================

    // Dashboard Encargado
    Route::get('/encargado/dashboard', function () {
        return view('encargado-dashboard');
    })->name('encargado.dashboard');


    Route::get('/encargado/perfil', function () {
    // Esta ruta carga la vista 'perfil-view.blade.php' que, a su vez,
    // renderiza el componente Livewire PerfilEncargado.
    return view('perfil-view');
})->name('encargado.perfil');


    // --- Rutas de Configuración Estándar ---
    Route::redirect('settings', 'settings/profile');

    Route::get('settings/profile', Profile::class)->name('settings.profile');
    Route::get('settings/password', Password::class)->name('settings.password');
    Route::get('settings/appearance', Appearance::class)->name('settings.appearance');

    Route::get('settings/two-factor', TwoFactor::class)
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');

});


// 4. Mantenemos la inclusión de auth.php
require __DIR__.'/auth.php';
