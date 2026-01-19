<?php

namespace App\Livewire\Components\Modal;

use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.empty')]
class Image extends Component
{
    public $temporaryImage;

    public function mount($temporaryImage)
    {
        $this->temporaryImage = $temporaryImage;
    }

    public function render()
    {
        return view('livewire.components.modal.image');
    }

    public function toggleModal(){
        $this->dispatch('toggleModal');
    }
}
