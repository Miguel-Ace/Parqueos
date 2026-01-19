<?php

namespace Database\Seeders;

use App\Models\Size;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SizesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sizes = ['Grande','Pequeño','Moto'];

        foreach ($sizes as $size) {
            Size::create(['size_sizes'=>$size]);
        }
    }
}
