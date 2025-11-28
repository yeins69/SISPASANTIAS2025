<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use App\Models\Estudiante;
use App\Models\Pasantia;
use App\Models\Solicitud;
use App\Models\Documento;
use App\Models\TipoDocumento; // Importación directa

class FormularioSolicitud extends Component
{
    use WithFileUploads;

    // Propiedades del formulario
    public $id_pasantia;
    public $tipo_solicitud = 'Postulacion';
    public $archivo_documento;
    public $id_tipo_documento_seleccionado;

    // Listas para desplegables
    public $pasantiasDisponibles;
    public $tiposDocumento;

    public Estudiante $estudiante;

    // Reglas de validación
    protected $rules = [
        'id_pasantia' => 'required|exists:pasantias,id',
        'tipo_solicitud' => 'required|string|max:100',
        'archivo_documento' => 'required|file|mimes:pdf|max:5120',
        'id_tipo_documento_seleccionado' => 'required|exists:tipos_documento,id',
    ];

    public function mount()
    {
        // Asegúrate de que el usuario esté autenticado y tenga una relación con Estudiante
        if (!Auth::check() || !Auth::user()->estudiante) {
            // Manejar error o redireccionar si el usuario no es un estudiante válido
            abort(403, 'Acceso denegado. Debe ser un estudiante autenticado.');
        }

        $this->estudiante = Auth::user()->estudiante;

        // Cargar listas
        $this->pasantiasDisponibles = Pasantia::with('empresa')->get();
        $this->tiposDocumento = TipoDocumento::all();
    }

    public function submitSolicitud()
    {
        $this->validate();

        \DB::transaction(function () {

            // 1. Crear la Solicitud
            $solicitud = Solicitud::create([
                'id_estudiante' => $this->estudiante->id,
                'id_pasantia' => $this->id_pasantia,
                'tipo_solicitud' => $this->tipo_solicitud,
                'id_estado' => 1, // Asumimos ID 1 = 'Pendiente'
                'cumple_requisitos_base' => true,
            ]);

            // 2. Guardar el archivo en el disco y registrar el Documento
            $ruta_archivo = $this->archivo_documento->store('documentos/' . $solicitud->id, 'public');

            Documento::create([
                'id_solicitud' => $solicitud->id,
                'id_tipo_documento' => $this->id_tipo_documento_seleccionado,
                'ruta_archivo' => $ruta_archivo,
                'id_estado' => 1, // Asumimos ID 1 = 'Pendiente'
            ]);
        });

        session()->flash('success', '¡Tu solicitud ha sido enviada exitosamente!');
        $this->reset(['id_pasantia', 'archivo_documento', 'id_tipo_documento_seleccionado']);
    }

    public function render()
    {
        return view('livewire.formulario-solicitud');
    }
}
