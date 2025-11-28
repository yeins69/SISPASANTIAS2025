<?php

namespace App\Livewire;

use Livewire\Component;

class PerfilEstudiante extends Component
{
    // Propiedades públicas que se sincronizan con el formulario de la vista.
    public $nombre = '';
    public $email = '';
    public $telefono = '';
    public $bio = '';
    public $fotoUrl = 'https://placehold.co/128x128/f3f4f6/a1a1aa?text=👤';

    public $message = '';
    public $isSuccess = false;

    // Se ejecuta al inicializar el componente. Aquí cargaríamos datos de la BD.
    public function mount()
    {
        // Simulamos cargar datos de un usuario autenticado
        // En una aplicación real, se usaría Auth::user() o una consulta a la DB
        $this->nombre = 'Juan Pérez Estudiante';
        $this->email = 'juan.perez@universidad.edu'; // Normalmente el email es fijo o se cambia aparte
        $this->telefono = '555-123-4567';
        $this->bio = 'Apasionado por la tecnología y la programación. Buscando oportunidades de crecimiento.';
    }

    // Método que maneja el envío del formulario.
    public function guardarPerfil()
    {
        // 1. Validar los campos
        $validated = $this->validate([
            'nombre' => 'required|string|max:255',
            'telefono' => 'nullable|string|max:20',
            'bio' => 'nullable|string|max:1000',
        ]);

        // Nota: En un entorno real, aquí se ejecutaría:
        // Auth::user()->update($validated);

        // 2. Simulación de guardado
        // Si usamos una base de datos, los cambios persistirían.
        // Como estamos en un ejemplo, solo actualizamos las variables y mostramos el éxito.

        // 3. Establecer mensaje de estado
        $this->isSuccess = true;
        $this->message = '¡Perfil actualizado con éxito! Cambios guardados.';

        // Ocultar el mensaje después de 5 segundos
        $this->js('setTimeout(() => this.message = "", 5000)');
    }

    // Método para simular la subida de una nueva foto
    public function simularSubidaFoto()
    {
        // En una implementación real, se usaría Livewire\WithFileUploads y se actualizaría la $fotoUrl
        $this->fotoUrl = 'https://placehold.co/128x128/9CA3AF/FFFFFF?text=Nueva+Foto';
        $this->isSuccess = true;
        $this->message = 'La funcionalidad de subida de archivos se ha simulado. ¡La foto ha cambiado!';
        $this->js('setTimeout(() => this.message = "", 5000)');
    }


    // El método render no necesita lógica, solo apunta a la vista.
    public function render()
    {
        return view('livewire.perfil-estudiante');
    }
}
