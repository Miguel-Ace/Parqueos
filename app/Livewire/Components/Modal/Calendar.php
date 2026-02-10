<?php

namespace App\Livewire\Components\Modal;

use Carbon\Carbon;
use Livewire\Component;
use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;

class Calendar extends Component
{
    public $year; // 2026
    public $number_month; // 1 - 12
    public $name_month; // Enero - Diciembre
    public $days_of_the_month; // 1 - 30
    public $array_name_day; // Lunes - Viernes
    public $array_name_month; // Ene - Dic
    public $numberDayStart; // 1 = lunes, 7 = domingo
    public $selected_days = [];

    public function mount(){
        $this->selected_days = session('selected_days') ?? [];
        $this->calendar();
    }

    public function render()
    {
        return view('livewire.components.modal.calendar');
    }

    public function updatedYear(){
        $this->calendar();
    }

    public function updatedNumberMonth(){
        $this->calendar();
    }

    public function calendar(){
        $this->year = $this->year ?? Carbon::now()->year;
        $this->number_month = $this->number_month ?? Carbon::now()->month;
        $this->name_month = nameMonth($this->number_month);
        $startMonth = Carbon::create($this->year, $this->number_month, 1);

        // Número del día (1 = lunes, 7 = domingo)
        $this->numberDayStart = $startMonth->dayOfWeekIso;

        // Nombre del día
        // $nameDay = $startMonth->locale('es')->dayName;

        $this->array_name_day = [1 => 'Lunes', 2 => 'Martes', 3 => 'Miércoles', 4 => 'Jueves', 5 => 'Viernes', 6 => 'Sábado', 7 => 'Domingo'];
        $this->array_name_month = [ 1  => 'Enero', 2  => 'Febrero', 3  => 'Marzo', 4  => 'Abril', 5  => 'Mayo', 6  => 'Junio', 7  => 'Julio', 8  => 'Agosto', 9  => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre',];

        $this->days_of_the_month = Carbon::create($this->year, $this->number_month)->daysInMonth;
    }

    public function pressButton($day){
        $daySelected = Carbon::parse("{$this->year}-{$this->number_month}-{$day}");
        $dayAvailable = now()->addDays(4);
        if ($daySelected <= $dayAvailable) return LivewireAlert::title('Las reservas se hacen con al menos 5 días de anticipación')->error()->show();

        if (count($this->selected_days) == 5) return LivewireAlert::title('5 días máximos seleccionable')->error()->show();

        $this->selected_days[$day] = ['day' => $day, 'numberMonth' => $this->number_month, 'year' => $this->year, 'date' => $daySelected];

        session()->put('selected_days', $this->selected_days);

        LivewireAlert::title("Dia {$day} de {$this->name_month} agregado")->success()->show();
    }

    public function toggleCalendario(){
        $this->dispatch('toggleCalendario');
    }
}
