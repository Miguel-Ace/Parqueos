<?php

namespace Database\Seeders;

use App\Models\Canton;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;

class CantonsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i=1 ; $i <= 7 ; $i++) {
            $cantones = Http::get("https://ubicaciones.paginasweb.cr/provincia/$i/cantones.json")->json();
    
            foreach ($cantones as $key => $canton) {
                Canton::create([
                    'id_provincia_cantons' => $i,
                    'canton_cantons' => $canton,
                    'numero_cantons' => $key
                ]);
            }
        }
    }
}
