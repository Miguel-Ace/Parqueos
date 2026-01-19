<?php

namespace App\Livewire\Pages\Config;

use App\Http\Controllers\Services\Config\ConfigService;
use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.empty')]
class Config extends Component
{
    // ID para edición
    public $editingId = null;

    // Indica que es configuración
    public $isConfig = true;
    
    protected ConfigService $service;

    public function mount()
    {
        count(User::all()) ? redirect()->route('login') : null;
    }

    public function render(ConfigService $service)
    {
        $contenidoTabla = $service->contenidoTabla();

        return view('livewire.pages.config.config', $contenidoTabla);
    }
}
