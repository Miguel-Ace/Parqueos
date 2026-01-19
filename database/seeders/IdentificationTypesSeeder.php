<?php

namespace Database\Seeders;

use App\Models\IdentificationType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class IdentificationTypesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = ['Cédula Física','Cédula Jurídica','DIMEX'];

        foreach ($types as $type) {
            IdentificationType::create(['tipo_cedula_identification_types'=>$type]);
        }
    }
}
