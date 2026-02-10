<?php

namespace App\Livewire\Components\Modal;

use Livewire\Component;

class ReservationDetail extends Component
{
    public function render()
    {
        $error_detail = session('error_detail') ?? [];
        $success_detail = session('success_detail') ?? [];
        return view('livewire.components.modal.reservation-detail', compact('error_detail','success_detail'));
    }

    public function toggleReservationDetail(){
        $this->dispatch('toggleReservationDetail');
    }
}
