<?php

namespace App\Livewire\Pages\EmployeeBranche;

use App\Http\Controllers\Services\EmployeeBranche\EmployeeBrancheService;
use App\Http\Controllers\Services\Service;
use Livewire\Component;
use Livewire\Attributes\On; 
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class EmployeeBranche extends Component
{
    public $title = 'Empleado / Sucursal';
    public $action = [];

    // Variable de los modales
    public $isOpenForm = false;

    // ID para edición
    public $editingId = null;

    protected EmployeeBrancheService $service;

    public function render(EmployeeBrancheService $service, Service $service2)
    {
        $this->action = $service2->actions($this->title);
        $contenidoTabla = $service->contenidoTabla();

        return view('livewire.pages.employee-branche.employee-branche', $contenidoTabla);
    }

    #[On('toggleForm')] 
    public function toggleForm($id = null){
        $id ? $this->editingId = $id : $this->editingId = null;
        $this->isOpenForm = !$this->isOpenForm;
    }
}
