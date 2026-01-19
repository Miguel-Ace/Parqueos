<?php

namespace Database\Seeders;

use App\Models\Module;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ModulesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $modules = [
            ['name_module' => 'Roles', 'icon_module' => 'bi bi-card-list', 'route_module' => 'role', 'type_module' => 'admin'],
            ['name_module' => 'Usuarios', 'icon_module' => 'bi bi-people-fill', 'route_module' => 'user', 'type_module' => 'admin'],
            ['name_module' => 'Permisos', 'icon_module' => 'bi bi-card-checklist', 'route_module' => 'authorization', 'type_module' => 'admin'],
            ['name_module' => 'Reservas', 'icon_module' => 'bi bi-book-half', 'route_module' => 'reserves', 'type_module' => 'modulo'],
            ['name_module' => 'Empleado / Sucursal', 'icon_module' => 'bi bi-menu-up', 'route_module' => 'employee_branche', 'type_module' => 'modulo'],
            ['name_module' => 'Sucursales', 'icon_module' => 'bi bi-buildings', 'route_module' => 'branches', 'type_module' => 'modulo'],
            ['name_module' => 'Parqueos', 'icon_module' => 'bi bi-p-circle', 'route_module' => 'parkings', 'type_module' => 'modulo'],
            ['name_module' => 'Vehiculos', 'icon_module' => 'bi bi-car-front-fill', 'route_module' => 'vehicles', 'type_module' => 'modulo'],
            ['name_module' => 'Control Acceso', 'icon_module' => 'bi bi-menu-up', 'route_module' => 'access_controls', 'type_module' => 'modulo'],
            ['name_module' => 'Horarios', 'icon_module' => 'bi bi-clock', 'route_module' => 'schedules', 'type_module' => 'modulo'],
        ];

        foreach ($modules as $moduleData) {
            Module::create($moduleData);
        }
    }
}
