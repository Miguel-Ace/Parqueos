<?php

namespace App\Livewire\Pages\AccessControl;

use App\Http\Controllers\Services\AccessControl\AccessControlService;
use App\Http\Controllers\Services\Service;
use Livewire\Component;
use Livewire\Attributes\On; 
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class AccessControl extends Component
{
    public $title = 'Control Acceso';
    public $action = [];

    // Variable de los modales
    public $isOpenForm = false;

    // ID para edición
    public $editingId = null;

    protected AccessControlService $service;

    public function render(AccessControlService $service, Service $service2)
    {
        $this->action = $service2->actions($this->title);
        $contenidoTabla = $service->contenidoTabla();

        return view('livewire.pages.access-control.access-control', $contenidoTabla);
    }

    #[On('toggleForm')] 
    public function toggleForm($id = null){
        $id ? $this->editingId = $id : $this->editingId = null;
        $this->isOpenForm = !$this->isOpenForm;
    }
}
