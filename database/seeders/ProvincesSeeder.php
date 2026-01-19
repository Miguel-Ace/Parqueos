<?php

namespace Database\Seeders;

use App\Models\Province;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;

class ProvincesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $provincias = Http::get('https://ubicaciones.paginasweb.cr/provincias.json')->json();

        foreach ($provincias as $provincia) {
            Province::create([
                'provincia_provinces' => $provincia
            ]);
        }
    }
}
