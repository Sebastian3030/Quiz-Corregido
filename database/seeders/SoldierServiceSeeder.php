<?php

namespace Database\Seeders;

use App\Models\SoldierService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SoldierServiceSeeder extends Seeder
{
    public function run(): void
    {
        // Soldier 1 (Juan) - Servicios 1 y 2
        SoldierService::create(['soldier_id' => 1, 'service_id' => 1]);
        SoldierService::create(['soldier_id' => 1, 'service_id' => 2]);

        // Soldier 2 (María) - Servicios 1 y 3
        SoldierService::create(['soldier_id' => 2, 'service_id' => 1]);
        SoldierService::create(['soldier_id' => 2, 'service_id' => 3]);

        // Soldier 3 (Carlos) - Servicios 2, 3 y 4
        SoldierService::create(['soldier_id' => 3, 'service_id' => 2]);
        SoldierService::create(['soldier_id' => 3, 'service_id' => 3]);
        SoldierService::create(['soldier_id' => 3, 'service_id' => 4]);

        // Soldier 4 (Ana) - Servicios 3 y 4
        SoldierService::create(['soldier_id' => 4, 'service_id' => 3]);
        SoldierService::create(['soldier_id' => 4, 'service_id' => 4]);

        // Soldier 5 (Pedro) - Servicio 1
        SoldierService::create(['soldier_id' => 5, 'service_id' => 1]);
    }
}
