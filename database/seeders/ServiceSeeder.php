<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        Service::create(['actividad_servicio' => 'Guardia']);
        Service::create(['actividad_servicio' => 'Patrulla']);
        Service::create(['actividad_servicio' => 'Entrenamiento']);
        Service::create(['actividad_servicio' => 'Mantenimiento']);
    }
}
