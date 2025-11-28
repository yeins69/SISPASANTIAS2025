<?php

namespace App\Livewire;

use Livewire\Component;
// Importa tus Modelos aquí, si son necesarios
// use App\Models\Company;

class RegistroEmpresa extends Component
{
    // Datos Personales del Estudiante (Simulación de datos cargados)
    public $nombreEstudiante = 'Nicola';
    public $apellidoEstudiante = 'Nicola';
    public $codigoEstudiante = '*********';

    // Campos del Formulario de Edición (Variables conectadas con el formulario)
    public $nombres;
    public $apellidos;
    public $email;
    public $dni;
    public $cel;
    public $tipoEstudiante = 'Disponible';

    // Datos de la Empresa (Variables conectadas con el formulario)
    public $nombreEmpresa;
    public $departamento;
    public $city;
    public $ruc;
    public $anosCreacion;
    public $estado;
    public $gerenteEmpresa;

    // Estado de la UI
    public $isEditing = false;
    public $showSuccessMessage = false;

    // Reglas de validación
    protected $rules = [
        'nombres' => 'required|string|max:50',
        'apellidos' => 'required|string|max:50',
        'email' => 'required|email|max:100',
        'dni' => 'required|string|max:20',
        'cel' => 'required|string|max:20',
        'nombreEmpresa' => 'required|string|max:100',
        'departamento' => 'required|string|max:50',
        'city' => 'required|string|max:50',
        'ruc' => 'required|string|max:20',
        'anosCreacion' => 'required|integer|min:1900|max:2025',
        'estado' => 'required|string|max:50',
        'gerenteEmpresa' => 'required|string|max:100',
    ];

    public function mount()
    {
        // Inicializar campos con datos de ejemplo
        $this->nombres = $this->nombreEstudiante;
        $this->apellidos = $this->apellidoEstudiante;
        $this->email = 'email@gmail.com';
        $this->dni = '*********';
        $this->cel = '+51 *** *** ***';

        $this->nombreEmpresa = 'Name de la empresa';
        $this->departamento = 'NYC';
        $this->city = 'NYC';
        $this->ruc = '+000 111 222 333';
        $this->anosCreacion = '2015';
        $this->estado = 'Disponible';
        $this->gerenteEmpresa = 'Name';
    }

    public function toggleEdit()
    {
        $this->isEditing = !$this->isEditing;
        $this->showSuccessMessage = false;
    }

    /**
     * Guarda los datos de la empresa.
     * Este método resuelve el error 'MethodNotFoundException' al coincidir con wire:submit.prevent="saveCompanyData".
     */
    public function saveCompanyData() // <-- Método renombrado
    {
        // Ejecuta la validación. Si falla, se detiene aquí y Livewire muestra los errores.
        $this->validate();

        // ---------------------------------------------------------------------
        // TODO: LÓGICA DE PERSISTENCIA EN BASE DE DATOS AQUÍ
        // ---------------------------------------------------------------------

        /*
        // Ejemplo de guardado:
        Company::create([
            'nombre' => $this->nombreEmpresa,
            'departamento' => $this->departamento,
            'ciudad' => $this->city,
            'ruc' => $this->ruc,
            'años_creacion' => $this->anosCreacion,
            'estado' => $this->estado,
            'gerente' => $this->gerenteEmpresa,
            // Aquí puedes enlazar la empresa con el usuario (estudiante) si es necesario.
        ]);
        */

        // Una vez guardado, restablecer el estado
        $this->isEditing = false;
        $this->showSuccessMessage = true;

        // Opcional: mostrar un mensaje flash para el usuario
        session()->flash('success', '¡Registro de empresa guardado con éxito!');

        // Opcional: actualizar datos estáticos
        $this->nombreEstudiante = $this->nombres;
        $this->apellidoEstudiante = $this->apellidos;

        // Opcional: limpiar los campos del formulario después del guardado.
        // $this->reset(['nombreEmpresa', 'departamento', 'city', ...]);
    }

    public function render()
    {
        return view('livewire.registro-empresa');
    }
}
