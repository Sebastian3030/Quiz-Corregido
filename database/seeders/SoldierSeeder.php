<?php

namespace Database\Seeders;

use App\Models\Soldier;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SoldierSeeder extends Seeder
{
    public function run(): void
    {
        Soldier::create([
            'nombre' => 'Juan',
            'apellido' => 'García',
            'grado' => 'Soldado',
            'army_corp_id' => 1,
            'quarter_id' => 1,
            'company_id' => 1,
        ]);

        Soldier::create([
            'nombre' => 'María',
            'apellido' => 'López',
            'grado' => 'Cabo',
            'army_corp_id' => 1,
            'quarter_id' => 1,
            'company_id' => 2,
        ]);

        Soldier::create([
            'nombre' => 'Carlos',
            'apellido' => 'Martínez',
            'grado' => 'Sargento',
            'army_corp_id' => 2,
            'quarter_id' => 2,
            'company_id' => 3,
        ]);

        Soldier::create([
            'nombre' => 'Ana',
            'apellido' => 'Rodríguez',
            'grado' => 'Teniente',
            'army_corp_id' => 3,
            'quarter_id' => 3,
            'company_id' => 4,
        ]);

        Soldier::create([
            'nombre' => 'Pedro',
            'apellido' => 'Sánchez',
            'grado' => 'Corporal',
            'army_corp_id' => 2,
            'quarter_id' => 2,
            'company_id' => 1,
        ]);
    }
}
