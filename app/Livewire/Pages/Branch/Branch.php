<?php

namespace App\Livewire\Pages\Branch;

use App\Http\Controllers\Services\Branch\BranchService;
use App\Http\Controllers\Services\Service;
use Livewire\Component;
use Livewire\Attributes\On; 
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class Branch extends Component
{
    public $title = 'Sucursales';
    public $action = [];

    // Variable de los modales
    public $isOpenForm = false;

    // ID para edición
    public $editingId = null;

    protected BranchService $service;

    public function render(BranchService $service, Service $service2)
    {
        $this->action = $service2->actions($this->title);
        $contenidoTabla = $service->contenidoTabla();

        return view('livewire.pages.branch.branch', $contenidoTabla);
    }

    #[On('toggleForm')] 
    public function toggleForm($id = null){
        $id ? $this->editingId = $id : $this->editingId = null;
        $this->isOpenForm = !$this->isOpenForm;
    }
}
