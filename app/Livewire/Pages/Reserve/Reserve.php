<?php

namespace App\Livewire\Pages\Reserve;

use App\Http\Controllers\Services\Service;
use App\Models\Branch;
use App\Models\EmployeeBranch;
use App\Models\Parking;
use App\Models\reserve as ModelsReserve;
use App\Models\Schedule;
use App\Models\User;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\On; 
use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class Reserve extends Component
{
    public $title = 'Reservaciones';
    public $action = [];
    // Estados de la reserva
    public $inicio_reserva = false;
    public $iniciar_sucursal = false;
    public $iniciar_parqueo = false;
    public $iniciar_vehiculo = false;
    public $numero_vista = 0;
    // Campos para la fecha
    // public $fecha;
    // public $hora_ini;
    // public $hora_fin;
    public $id_horario = '';
    // Campo para la sucursal
    public $id_sucursal;
    // Campo para el parqueo
    public $id_parqueo;
    // Campo para el vehiculo
    public $id_vehiculo;
    // Campo para el empleado
    public $id_empleado = '';
    // Modal del calendario
    public $calendar = false;
    // Modal del calendario
    public $reservation_detail = false;

    // ID para edición
    public $editingId = null;

    public function updatedIdEmpleado($e){
        $this->id_empleado = $e;
        session()->forget('selected_days');
        session()->forget('error_detail');
        session()->forget('success_detail');
        $this->iniciarReserva();
    }

    public function render()
    {
        $siguiente = [1 => 'iniciarReserva', 2 => 'iniciarSucursal', 3 => 'iniciarParqueo', 4 => 'iniciarVehiculo'];
        $rolNameUsuario = Auth::user()->getRoleNames()[0];

        // $sucursales = $rolNameUsuario == 'super admin' 
        // ? Branch::all() 
        // : EmployeeBranch::where('id_usuario_employee_branches', Auth::id())->get()->map(function ($item) { return $item->branch; });

        $sucursales = EmployeeBranch::where('id_usuario_employee_branches', !empty($this->id_empleado) ? $this->id_empleado : Auth::id())->get()->map(function ($item) { return $item->branch; });
        
        $empleados = User::where('activo',true)->where('id','!=',1)->get();

        $vehiculos = !empty($this->id_empleado) && $rolNameUsuario == 'super admin' 
        ? Vehicle::where('id_usuario_vehicle',$this->id_empleado)->get()
        : Vehicle::where('id_usuario_vehicle',Auth::id())->get();

        $sucursalSeleccionada = Branch::find($this->id_sucursal);
        $parqueoSeleccionada = Parking::find($this->id_parqueo);
        $vehiculoleccionada = Vehicle::find($this->id_vehiculo);

        $reservas = $rolNameUsuario == 'super admin' 
        ? ModelsReserve::where('activo_reserves',true)->get()
        : ModelsReserve::where('id_usuario_reserves',Auth::id())->where('activo_reserves',true)->get();

        $horarios = Schedule::all();

        return view('livewire.pages.reserve.reserve', compact('siguiente','rolNameUsuario','sucursales','empleados','vehiculos','sucursalSeleccionada','parqueoSeleccionada','vehiculoleccionada','reservas','horarios'));
    }

    public function resetearCampos(){
        $this->id_horario = '';
        $this->id_sucursal = null;
        $this->id_parqueo = null;
        $this->id_vehiculo = null;
    }

    public function cerrarTodo(){
        $this->inicio_reserva = false;
        $this->numero_vista = 0;
        $this->id_empleado = '';
        $this->resetearCampos();
    }

    public function resetearPantalla(){
        // $this->inicio_reserva = false;
        $this->iniciar_sucursal = false;
        $this->iniciar_parqueo = false;
        $this->iniciar_vehiculo = false;
        $this->numero_vista = 0;
    }

    public function iniciarReserva(){
        $this->resetearPantalla();
        $this->inicio_reserva = true;
        $this->numero_vista = 1;
    }
    
    public function iniciarSucursal(){
        $this->resetearPantalla();
        $this->iniciar_sucursal = true;
        $this->numero_vista = 2;
    }
    
    public function iniciarParqueo(){
        $this->resetearPantalla();
        $this->iniciar_parqueo = true;
        $this->numero_vista = 3;
    }
    
    public function iniciarVehiculo(){
        $this->resetearPantalla();
        $this->iniciar_vehiculo = true;
        $this->numero_vista = 4;
    }

    public function asignarSucursal($id){
        $this->id_sucursal = $id;
        $this->id_parqueo = null;
        LivewireAlert::title('Sucursal Seleccionado')->success()->show();
        $this->iniciarParqueo();
    }

    public function asignarParqueo($id){
        $this->id_parqueo = $id;
        LivewireAlert::title('Parqueo Seleccionado')->success()->show();
        $this->iniciarVehiculo();
    }

    public function asignarVehiculo($id){
        $this->id_vehiculo = $id;
        LivewireAlert::title('Vehiculo Seleccionado')->success()->show();
    }

    public function crearReserva(Service $service){
        $data = [
            'id_horario' => $this->id_horario,
            'id_sucursal' => $this->id_sucursal,
            'id_parqueo' => $this->id_parqueo,
            'id_vehiculo' => $this->id_vehiculo,
        ];

        foreach ($data as $item) {
            if(empty($item)) return LivewireAlert::title('Completar todos los campos')->error()->show();
        }
        
        $selected_days = session('selected_days') ?? [];

        if (count($selected_days) == 0) return LivewireAlert::title('Selecciona una fecha del calendario')->error()->show();

        $error_detail = [];
        $success_detail = [];

        foreach ($selected_days as $item) {
            $nameMonth = nameMonth($item['numberMonth']);
            $dateString = "{$item['day']} de {$nameMonth} de {$item['year']}";

            $reservaExistente = ModelsReserve::where('activo_reserves', true)
            ->where('id_parqueo_reserves', $this->id_parqueo)
            ->where('id_vehiculo_reserves', $this->id_vehiculo)
            ->whereDate('fecha_hora_inicia_reserves', $item['date'])
            ->exists(); 
            
            // if($reservaExistente) return LivewireAlert::title('Este vehículo ya tiene una reserva activa en este parqueo')->error()->show();
            if($reservaExistente){
                $error_detail[] = ['date' => $dateString, 'message' => 'Este vehículo ya tiene una reserva activa en este parqueo'];
                continue;
            }
    
            // if(now()->addDays(4) >= $item['date']) return LivewireAlert::title('Las reservas se hacen con al menos 5 días de anticipación')->error()->show();
            if(now()->addDays(4) >= $item['date']) continue;
    
            $horario = Schedule::find($this->id_horario);
            // if (!$horario) return LivewireAlert::title('Horario no encontrado')->error()->show();
            if (!$horario){
                $error_detail[] = ['date' => $dateString, 'message' => 'Horario no encontrado'];
                continue;
            }

            $vehicle = Vehicle::find($this->id_vehiculo);
            // if (!$vehicle) return LivewireAlert::title('Vehículo no encontrado')->error()->show();
            if (!$vehicle){
                $error_detail[] = ['date' => $dateString, 'message' => 'Vehículo no encontrado'];
                continue;
            }
    
            $reserva = new ModelsReserve;
            $reserva->id_usuario_reserves = !empty($this->id_empleado) ? $this->id_empleado : Auth::id();
            $reserva->id_sucursal_reserves = $this->id_sucursal;
            $reserva->id_parqueo_reserves = $this->id_parqueo;
            $reserva->id_vehiculo_reserves = $this->id_vehiculo;
            $reserva->fecha_hora_inicia_reserves = "{$item['date']->format('Y-m-d')} {$horario->horario_entrada_schedules}";
            $reserva->fecha_hora_final_reserves = "{$item['date']->format('Y-m-d')} {$horario->horario_salida_schedules}";
            $reserva->id_size_reserves = $vehicle->id_size_vehicle;
    
            $cantidadLugares = $service->obtenerNombresTamaños($vehicle->id_size_vehicle)[0] ?? null;
            $lugaresOcupados = $service->obtenerNombresTamaños($vehicle->id_size_vehicle)[1] ?? null;
    
            $parqueo = Parking::find($this->id_parqueo);
    
            if (empty(explode(',',$parqueo->$lugaresOcupados ?? '')[0])) {
                $reserva->espacio_reservado_reserves = 1;
                $parqueo->$lugaresOcupados = '1';
                $parqueo->save();
            }else{
                $totalOcupados = [];
    
                for ($i=1; $i <= $parqueo->$cantidadLugares; $i++) { 
                    $totalOcupados[] = $i;
                }
    
                $espacio = valoresUnicosArray($totalOcupados, explode(',',$parqueo->$lugaresOcupados));
    
                if (count($espacio) == 0) {
                    // return LivewireAlert::title('No hay espacios disponibles en el parqueo seleccionado')->error()->show();
                    $error_detail[] = ['date' => $dateString, 'message' => 'No hay espacios disponibles en el parqueo seleccionado'];
                    continue;
                }
    
                $reserva->espacio_reservado_reserves = $espacio[0];
    
                $parqueo->$lugaresOcupados = $parqueo->$lugaresOcupados . ',' . $espacio[0];
                $parqueo->save();
            }
    
            $success_detail[] = ['date' => $dateString];

            $reserva->save();
        }

        if (count($error_detail) > 0) {
            session()->put('error_detail', $error_detail);
        }

        if (count($success_detail) > 0) {
            session()->put('success_detail', $success_detail);
        }

        if (count($error_detail) > 0 || count($success_detail) > 0) {
            $this->toggleReservationDetail();
        }
        
        // LivewireAlert::title('Reservación Guardada')->success()->show();

        $this->cerrarTodo();
    }

    public function cancelarReserva(Service $service, $id){
        // $reserva = ModelsReserve::find($id);
        // $reserva->activo_reserves = false;
        // $reserva->save();

        // $parqueo = Parking::find($reserva->id_parqueo_reserves);
        // $campoLugaresOcupados = $service->obtenerNombresTamaños($reserva->id_size_reserves)[1];
        // $lugaresOcupados = collect(explode(',', $parqueo->$campoLugaresOcupados))->filter(function ($item) use ($reserva) {
        //     return $item != $reserva->espacio_reservado_reserves;
        // });

        // $parqueo->$campoLugaresOcupados = $lugaresOcupados->implode(',');
        // $parqueo->save();

        $service->cancelarReserva($id);
        
        LivewireAlert::title('Reservación Cancelada')->success()->show();
    }

    #[On('toggleCalendario')] 
    public function toggleCalendario(){
        $this->calendar = !$this->calendar;
    }

    #[On('toggleReservationDetail')] 
    public function toggleReservationDetail(){
        $this->reservation_detail = !$this->reservation_detail;
    }
}
