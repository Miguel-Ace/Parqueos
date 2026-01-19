<?php

namespace Database\Seeders;

use App\Models\Authorization;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AuthorizationsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i=1 ; $i <= 10 ; $i++) { 
            Authorization::create([
                'id_rol_permission' => 1,
                'id_user_permission' => null,
                'id_module_permission' => $i,
                'edit_permission' => 1,
                'create_permission' => 1,
                'all_permission' => 1,
            ]);
        }
    }
}
