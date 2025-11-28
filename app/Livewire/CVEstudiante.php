<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads; // Importante para la subida de archivos
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class CVEstudiante extends Component
{
    use WithFileUploads;

    // Propiedad para el archivo que se va a subir
    public $cvFile;

    // Propiedad para almacenar la URL o el nombre del CV ya guardado
    public $cvUrl = null;
    public $cvNombreArchivo = null;

    // Estado de la interfaz de usuario
    public $message = '';
    public $isSuccess = false;

    // En una aplicación real, el userId sería fijo por la autenticación
    protected $userId = 'estudiante-123';

    public function mount()
    {
        // En un entorno real, buscaríamos la URL del CV en la base de datos
        // $this->cvUrl = Auth::user()->cv_path;

        // Simulación: Si hay un CV guardado previamente
        $pathSimulado = "cvs/{$this->userId}/cv_actual.pdf";
        if (Storage::disk('public')->exists($pathSimulado)) {
            $this->cvUrl = Storage::disk('public')->url($pathSimulado);
            $this->cvNombreArchivo = basename($pathSimulado);
        }
    }

    // Método que maneja la subida del archivo
    public function subirCV()
    {
        // 1. Validar el archivo
        $this->validate([
            'cvFile' => 'required|file|mimes:pdf|max:2048', // 2MB máximo, solo PDF
        ], [
            'cvFile.required' => 'Debes seleccionar un archivo PDF para subir.',
            'cvFile.mimes' => 'El archivo debe ser un PDF.',
            'cvFile.max' => 'El tamaño máximo del archivo es 2MB.',
        ]);

        try {
            // 2. Definir la ruta de almacenamiento
            // Almacenamos en storage/app/public/cvs/{userId}/
            $nombreOriginal = $this->cvFile->getClientOriginalName();
            $path = $this->cvFile->storeAs(
                "cvs/{$this->userId}",
                'cv_' . time() . '_' . $nombreOriginal, // Nombre único para evitar colisiones
                'public' // Usamos el disco 'public' (requiere symlink)
            );

            // 3. Actualizar la base de datos (simulado)
            // Auth::user()->update(['cv_path' => $path]);
            $this->cvUrl = Storage::disk('public')->url($path);
            $this->cvNombreArchivo = basename($path);

            // 4. Resetear el campo de subida
            $this->cvFile = null;

            // 5. Mostrar mensaje de éxito
            $this->isSuccess = true;
            $this->message = "✅ CV subido con éxito. Archivo: " . $this->cvNombreArchivo;

            $this->js('setTimeout(() => this.message = "", 5000)');

        } catch (\Exception $e) {
            $this->isSuccess = false;
            $this->message = "❌ Error al procesar la subida: " . $e->getMessage();
        }
    }

    // Método para eliminar el CV actual
    public function eliminarCV()
    {
        // 1. Encontrar el archivo en la ruta (si existe)
        if ($this->cvUrl) {
            // Se asume que el cvUrl es accesible o se puede mapear al path de storage
            $pathToDelete = "cvs/{$this->userId}/{$this->cvNombreArchivo}";

            if (Storage::disk('public')->exists($pathToDelete)) {
                Storage::disk('public')->delete($pathToDelete);
                // Auth::user()->update(['cv_path' => null]);

                $this->cvUrl = null;
                $this->cvNombreArchivo = null;
                $this->isSuccess = false;
                $this->message = '🗑️ CV eliminado correctamente.';

            } else {
                $this->isSuccess = false;
                $this->message = 'El archivo no se encontró para eliminar.';
            }
        } else {
            $this->message = 'No hay CV para eliminar.';
            $this->isSuccess = false;
        }

        $this->js('setTimeout(() => this.message = "", 5000)');
    }


    public function render()
    {
        return view('livewire.cv-estudiante');
    }
}
