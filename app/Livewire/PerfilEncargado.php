<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Log;

class PerfilEncargado extends Component
{
    use WithFileUploads;

    // Estado del componente
    public $profileData = [];
    public $excelFile; // Variable para almacenar el archivo subido
    public $isModalOpen = false;
    public $isProcessing = false;
    public $importMessage = '';
    public $importSuccess = false;

    // Variables de Firebase (asumidas)
    public $appId;
    public $userId;

    public function mount()
    {
        // Inicialización de variables de entorno (simulación)
        // En el entorno Canvas, estas variables se cargarían con valores reales.
        $this->appId = env('APP_ID', 'default-app-id');
        $this->userId = env('USER_ID', 'encargado-123');

        // Cargar datos del perfil del encargado desde Firestore (Simulación)
        $this->loadProfileData();
    }

    /**
     * Simula la carga de datos del perfil del encargado desde Firestore.
     * Ruta: /artifacts/{appId}/users/{userId}/profile
     */
    private function loadProfileData()
    {
        // --------------------------------------------------------------------------
        // SIMULACIÓN DE DATOS DEL PERFIL
        // --------------------------------------------------------------------------
        $this->profileData = [
            'nombre' => 'Lic. Sofia Morales',
            'email' => 'sofia.morales@universidad.edu',
            'rol' => 'Encargado de Pasantías',
            'departamento' => 'Decanato Académico',
            'ultimaConexion' => now()->format('d M Y H:i:s'),
            'fotoUrl' => 'https://placehold.co/150x150/5B21B6/ffffff?text=SM', // Placeholder
        ];
        // --------------------------------------------------------------------------
    }

    public function openImportModal()
    {
        $this->isModalOpen = true;
        $this->reset(['excelFile', 'importMessage', 'importSuccess']); // Resetear estado al abrir
    }

    public function closeImportModal()
    {
        $this->isModalOpen = false;
    }

    /**
     * Procesa el archivo Excel subido.
     */
    public function importStudents()
    {
        // 1. Validar el archivo
        $this->validate([
            'excelFile' => 'required|mimes:xlsx,xls|max:5120', // Máx 5MB y formatos válidos
        ], [
            'excelFile.required' => 'Debe seleccionar un archivo Excel para importar.',
            'excelFile.mimes' => 'El archivo debe ser de tipo Excel (xlsx o xls).',
            'excelFile.max' => 'El archivo no debe exceder los 5MB.',
        ]);

        $this->isProcessing = true;
        $this->importMessage = 'Procesando archivo... Esto puede tardar unos segundos.';
        $this->importSuccess = false; // Asegurar que no muestra éxito mientras procesa

        // --------------------------------------------------------------------------
        // LÓGICA DE PROCESAMIENTO REAL Y ESCRITURA A FIRESTORE
        // *Aquí se usaría una librería como PHPSpreadsheet para leer el $this->excelFile*
        // *Y luego se insertaría cada estudiante en la colección pública de Firestore:*
        // * /artifacts/{appId}/public/data/students *
        // --------------------------------------------------------------------------

        // Simulación de resultados después de 3 segundos
        sleep(3);

        $studentsImported = rand(10, 50);

        // --------------------------------------------------------------------------

        $this->isProcessing = false;
        $this->importSuccess = true;
        $this->importMessage = "¡Importación exitosa! Se añadieron {$studentsImported} estudiantes a la base de datos.";
    }

    public function render()
    {
        return view('livewire.perfil-encargado');
    }
}
