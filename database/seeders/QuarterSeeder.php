<?php

namespace Database\Seeders;

use App\Models\Quarter;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class QuarterSeeder extends Seeder
{
    public function run(): void
    {
        Quarter::create(['nombre' => 'Cuartel Principal', 'ubicacion' => 'Centro de la ciudad']);
        Quarter::create(['nombre' => 'Cuartel Segunda Base', 'ubicacion' => 'Zona norte']);
        Quarter::create(['nombre' => 'Cuartel de Entrenamiento', 'ubicacion' => 'Zona rural']);
    }
}
