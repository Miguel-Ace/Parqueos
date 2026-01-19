<?php

namespace App\Livewire\Pages\Vehicle;

use App\Http\Controllers\Services\Service;
use App\Http\Controllers\Services\Vehicle\VehicleService;
use Livewire\Component;
use Livewire\Attributes\On; 
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class Vehicle extends Component
{
    public $title = 'Vehiculos';
    public $action = [];

    // Variable de los modales
    public $isOpenForm = false;

    // ID para edición
    public $editingId = null;

    protected VehicleService $service;

    public function render(VehicleService $service, Service $service2)
    {
        $this->action = $service2->actions($this->title);
        $contenidoTabla = $service->contenidoTabla();

        return view('livewire.pages.vehicle.vehicle', $contenidoTabla);
    }

    #[On('toggleForm')] 
    public function toggleForm($id = null){
        $id ? $this->editingId = $id : $this->editingId = null;
        $this->isOpenForm = !$this->isOpenForm;
    }
}
