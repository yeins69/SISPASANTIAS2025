<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Rule;
use Livewire\WithPagination;

class RegistroPasantias extends Component
{
    use WithPagination;

    // --- Propiedades del Formulario ---

    // ID de la pasantía que se está editando (null para crear)
    public $editingId = null;

    #[Rule('required|string|min:3')]
    public $empresa = '';

    #[Rule('required|string|min:3')]
    public $cargo = '';

    #[Rule('required|date')]
    public $fechaInicio = '';

    #[Rule('nullable|date|after_or_equal:fechaInicio')]
    public $fechaFin = '';

    #[Rule('nullable|string|max:500')]
    public $descripcion = '';

    // --- Propiedades de la Interfaz ---
    public $message = '';
    public $isSuccess = false;

    // --- Datos Simulados (Reemplazar con Firestore) ---
    // En una aplicación real, se usaría una base de datos.
    // Usaremos un array simulado para la lógica.
    public $pasantias = [
        [
            'id' => 1,
            'empresa' => 'Tech Solutions Corp.',
            'cargo' => 'Desarrollador Junior',
            'fechaInicio' => '2023-01-15',
            'fechaFin' => '2023-06-15',
            'descripcion' => 'Participación en el desarrollo frontend de una aplicación de gestión interna.'
        ],
        [
            'id' => 2,
            'empresa' => 'Marketing Digital Hub',
            'cargo' => 'Analista de Datos',
            'fechaInicio' => '2024-03-01',
            'fechaFin' => null, // Pasantía actual
            'descripcion' => 'Análisis de campañas publicitarias y generación de reportes KPI.'
        ]
    ];
    private $nextId = 3;

    // --- Lógica de Componente ---

    public function mount()
    {
        // Ordenar pasantías por fecha de inicio descendente
        $this->pasantias = collect($this->pasantias)->sortByDesc('fechaInicio')->values()->all();
    }

    public function guardarPasantia()
    {
        $validated = $this->validate();

        if ($this->editingId) {
            // --- EDITAR ---
            $index = collect($this->pasantias)->search(fn($item) => $item['id'] == $this->editingId);

            if ($index !== false) {
                // Actualizar los datos
                $this->pasantias[$index]['empresa']     = $validated['empresa'];
                $this->pasantias[$index]['cargo']       = $validated['cargo'];
                $this->pasantias[$index]['fechaInicio'] = $validated['fechaInicio'];
                $this->pasantias[$index]['fechaFin']    = $validated['fechaFin'];
                $this->pasantias[$index]['descripcion'] = $validated['descripcion'];

                $this->isSuccess = true;
                $this->message = '✅ Pasantía actualizada con éxito.';
            } else {
                 $this->isSuccess = false;
                 $this->message = '❌ Error: Pasantía no encontrada.';
            }

        } else {
            // --- CREAR ---
            $newPasantia = array_merge($validated, ['id' => $this->nextId++]);

            // Agregar al inicio del array para que aparezca primero
            array_unshift($this->pasantias, $newPasantia);

            $this->isSuccess = true;
            $this->message = '🎉 Pasantía registrada con éxito.';
        }

        $this->resetForm();
        $this->pasantias = collect($this->pasantias)->sortByDesc('fechaInicio')->values()->all(); // Reordenar
        $this->js('setTimeout(() => this.message = "", 5000)');
    }

    public function editarPasantia($pasantiaId)
    {
        $pasantia = collect($this->pasantias)->firstWhere('id', $pasantiaId);

        if ($pasantia) {
            $this->editingId   = $pasantia['id'];
            $this->empresa     = $pasantia['empresa'];
            $this->cargo       = $pasantia['cargo'];
            $this->fechaInicio = $pasantia['fechaInicio'];
            $this->fechaFin    = $pasantia['fechaFin'];
            $this->descripcion = $pasantia['descripcion'];

            // Desplazarse al formulario
            $this->js('window.scrollTo({ top: 0, behavior: "smooth" })');
        } else {
            $this->message = 'Pasantía a editar no encontrada.';
            $this->isSuccess = false;
        }
    }

    public function eliminarPasantia($pasantiaId)
    {
        $this->pasantias = collect($this->pasantias)->filter(fn($item) => $item['id'] != $pasantiaId)->values()->all();

        $this->isSuccess = false; // Mensaje de aviso de eliminación
        $this->message = '🗑️ Pasantía eliminada correctamente.';

        // Si el elemento eliminado era el que se estaba editando, resetear el formulario
        if ($this->editingId == $pasantiaId) {
            $this->resetForm();
        }

        $this->js('setTimeout(() => this.message = "", 5000)');
    }

    public function resetForm()
    {
        $this->reset(['empresa', 'cargo', 'fechaInicio', 'fechaFin', 'descripcion', 'editingId']);
        $this->resetValidation();
    }

    public function render()
    {
        // Simulamos paginación si se necesitara: $pasantiasPaginadas = $this->pasantias->paginate(5);

        return view('livewire.registro-pasantias');
    }
}
