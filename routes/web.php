<?php

use App\Livewire\Pages\AccessControl\AccessControl;
use App\Livewire\Pages\Admin\Authorization;
use App\Livewire\Pages\Admin\Permission;
use App\Livewire\Pages\Admin\Role;
use App\Livewire\Pages\Admin\User;
use App\Livewire\Pages\Branch\Branch;
use App\Livewire\Pages\Config\Config;
use App\Livewire\Pages\Dashboard\Dashboard;
use App\Livewire\Pages\EmployeeBranche\EmployeeBranche;
use App\Livewire\Pages\Parking\Parking;
use App\Livewire\Pages\Profile\Profile;
use App\Livewire\Pages\Reserve\Reserve;
use App\Livewire\Pages\Schedule\Schedule;
use App\Livewire\Pages\Vehicle\Vehicle;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
})->name('home');

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/perfil', Profile::class)->name('profile');
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    
    Route::get('/reservas', Reserve::class)->name('reserves');
    Route::get('/sucursales', Branch::class)->name('branches');
    Route::get('/parqueos', Parking::class)->name('parkings');
    Route::get('/vehiculos', Vehicle::class)->name('vehicles');
    Route::get('/control_accesos', AccessControl::class)->name('access_controls');
    Route::get('/horarios', Schedule::class)->name('schedules');
    Route::get('/empleados_sucursales', EmployeeBranche::class)->name('employee_branche');
    
    Route::get('/roles', Role::class)->name('role');
    Route::get('/permisos', Authorization::class)->name('authorization');
    Route::get('/usuarios', User::class)->name('user');
});

Route::get('/configuracion', Config::class)->name('config');

require __DIR__.'/auth.php';
