<?php

namespace App\Livewire\Pages\Dashboard;

use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class Dashboard extends Component
{
    public $title = 'Dashboard';

    public function render()
    {
        return view('livewire.pages.dashboard.dashboard');
    }
}
