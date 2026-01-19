<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use PhpParser\Node\Expr\AssignOp\Mod;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UsersSeeder::class,
            ModulesSeeder::class,
            AuthorizationsSeeder::class,
            ProvincesSeeder::class,
            CantonsSeeder::class,
            DistrictsSeeder::class,
            SizesSeeder::class,
            IdentificationTypesSeeder::class,
        ]);
    }
}
