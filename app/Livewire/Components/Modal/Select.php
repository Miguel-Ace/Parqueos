<?php

namespace App\Livewire\Components\Modal;

use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.empty')]
class Select extends Component
{
    public $search;
    public $modelSearch;
    public $campoSearch;
    public $relationSearch;
    public $nameModalSearch;

    public function mount($modelSearch, $campoSearch, $relationSearch, $nameModalSearch)
    {
        $this->modelSearch = $modelSearch;
        $this->campoSearch = $campoSearch;
        $this->relationSearch = $relationSearch;
        $this->nameModalSearch = $nameModalSearch;
    }

    public function render()
    {
        $buscadorSelects = $this->modelSearch ? $this->modelSearch::when($this->search, function($query) {
            $query->whereRaw("LOWER($this->campoSearch) LIKE ?",['%'.strtolower($this->search).'%']);
        })->get() : [];

        return view('livewire.components.modal.select', compact('buscadorSelects'));
    }

    public function toggleModal(){
        $this->dispatch('toggleModal');
    }

    public function applySelectValue($id){
        $this->dispatch('applySelectValue', $id);
    }
}
