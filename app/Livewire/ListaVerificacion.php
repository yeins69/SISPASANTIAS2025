<?php

namespace App\Livewire;

use Livewire\Component;

// Este componente servirá para que el Encargado/Admin vea y gestione
// las solicitudes de pasantía pendientes.
class ListaVerificacion extends Component
{
    // Aquí se manejarán las propiedades de datos, como la lista de solicitudes.
    public $solicitudes = [];

    // Inicializa o carga datos al montar el componente (simulación de datos por ahora)
    public function mount()
    {
        // En una aplicación real, aquí cargarías datos de la base de datos:
        // $this->solicitudes = Solicitud::where('estado', 'pendiente')->get();

        // Simulación de datos para que el componente no esté vacío
        $this->solicitudes = [
            (object)['id' => 1, 'nombre_estudiante' => 'Juan Pérez', 'fecha_solicitud' => '2024-05-10', 'estado' => 'Pendiente'],
            (object)['id' => 2, 'nombre_estudiante' => 'Ana López', 'fecha_solicitud' => '2024-05-12', 'estado' => 'Pendiente'],
        ];
    }

    public function render()
    {
        return view('livewire.lista-verificacion');
    }
}

