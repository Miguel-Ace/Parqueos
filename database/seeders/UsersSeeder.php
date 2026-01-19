<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = new User();
        $user->name = 'Super Admin';
        $user->email = 'acevedo51198mac@gmail.com';
        $user->password = Hash::make(12345678);
        $user->nombre_app = 'System';
        $user->logo_app = 'https://www.beesys.net/wp-content/uploads/2025/Prueba/LogoApp/logo1.jpg';
        $user->save();

        $user->assignRole('super admin');
    }
}
