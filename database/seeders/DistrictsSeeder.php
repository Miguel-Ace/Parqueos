<?php

namespace Database\Seeders;

use App\Models\Canton;
use App\Models\District;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;

class DistrictsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (Canton::all() as $value) {
            $distritos = Http::get("https://ubicaciones.paginasweb.cr/provincia/$value->id_provincia_cantons/canton/$value->numero_cantons/distritos.json")->json();
    
            foreach ($distritos as $distrito) {
                District::create([
                    'distrito_districts' => $distrito,
                    'id_canton_districts' => $value->numero_cantons,
                    'id_provincia_districts' => $value->id_provincia_cantons
                ]);
            }
        }
    }
}
