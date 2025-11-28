<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class CurriculumUpload extends Component
{
    use WithFileUploads;

    // Propiedad para el archivo que el usuario sube
    public $cvFile;

    // Propiedad para la URL temporal de previsualización (corrige el error en el Blade)
    public $previewUrl;

    // Propiedad para almacenar la ruta del CV ya guardado (simulado)
    // En una aplicación real, esto se cargaría desde la base de datos.
    public $currentCvPath = 'cv_ejemplo/mi_curriculum_guardado.pdf';
    public $currentCvFileName = 'mi_curriculum_guardado.pdf';

    // Al inicializar el componente, podemos simular la carga del CV existente
    public function mount()
    {
        // En un escenario real, buscarías el CV del usuario en la BD.
        // Aquí simulamos que ya hay uno subido.
        if (!empty($this->currentCvPath)) {
            // Livewire no genera URLs temporales para archivos ya persistentes.
            // Esto solo es informativo, ya que la lógica de previsualización compleja va en el Blade
        }
    }

    /**
     * Se ejecuta automáticamente cuando la propiedad $cvFile cambia.
     * Genera la URL temporal para la previsualización en el Blade.
     */
    public function updatedCvFile()
    {
        // Validación básica antes de generar la URL de previsualización
        $this->validate([
            'cvFile' => 'required|mimes:pdf|max:5120', // Máx 5MB
        ]);

        try {
            // Genera la URL temporal que el iFrame en el Blade puede usar.
            // Esta URL solo es válida por un corto tiempo.
            $this->previewUrl = $this->cvFile->temporaryUrl();
            session()->flash('success', 'Archivo de CV listo para previsualizar.');
        } catch (\Exception $e) {
            session()->flash('error', 'Error al generar la previsualización: ' . $e->getMessage());
            $this->previewUrl = null;
        }
    }

    /**
     * Maneja la lógica de guardar el archivo CV de forma persistente.
     */
    public function save()
    {
        $this->validate([
            'cvFile' => 'required|mimes:pdf|max:5120', // Máx 5MB
        ]);

        try {
            $user = Auth::user();
            $fileName = 'cv_' . $user->id . '_' . time() . '.pdf';

            // Simulación: Guardar el archivo en storage/app/public/cvs
            $path = $this->cvFile->storeAs('public/cvs', $fileName);

            // En una aplicación real, actualizarías el registro del usuario en la BD con la nueva ruta ($path).

            // Actualizar variables de estado para reflejar el nuevo CV guardado
            $this->currentCvPath = Storage::url($path);
            $this->currentCvFileName = $fileName;
            $this->cvFile = null; // Limpiar el campo de subida
            $this->previewUrl = null; // Limpiar la previsualización temporal

            session()->flash('success', '¡Curriculum Vitae subido y guardado exitosamente!');

        } catch (\Exception $e) {
            session()->flash('error', 'Error al guardar el CV: ' . $e->getMessage());
        }
    }

    /**
     * Renderiza la vista Blade asociada.
     */
    public function render()
    {
        return view('livewire.curriculum-upload');
    }
}
