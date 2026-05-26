<?php

namespace Database\Seeders;

use App\Models\ArmyCorp;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ArmyCorpSeeder extends Seeder
{
    public function run(): void
    {
        ArmyCorp::create(['denominacion' => 'Cuerpo del Ejército del Centro']);
        ArmyCorp::create(['denominacion' => 'Cuerpo del Ejército del Norte']);
        ArmyCorp::create(['denominacion' => 'Cuerpo del Ejército del Sur']);
    }
}
