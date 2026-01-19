<?php

namespace App\Livewire\Pages\Parking;

use App\Http\Controllers\Services\Parking\ParkingService;
use App\Http\Controllers\Services\Service;
use Livewire\Component;
use Livewire\Attributes\On; 
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class Parking extends Component
{
    public $title = 'Parqueos';
    public $action = [];

    // Variable de los modales
    public $isOpenForm = false;

    // ID para edición
    public $editingId = null;

    protected ParkingService $service;

    public function render(ParkingService $service, Service $service2)
    {
        $this->action = $service2->actions($this->title);
        $contenidoTabla = $service->contenidoTabla();

        return view('livewire.pages.parking.parking', $contenidoTabla);
    }

    #[On('toggleForm')] 
    public function toggleForm($id = null){
        $id ? $this->editingId = $id : $this->editingId = null;
        $this->isOpenForm = !$this->isOpenForm;
    }
}
