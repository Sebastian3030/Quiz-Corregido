<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    public function run(): void
    {
        Company::create(['actividad' => 'Infantería']);
        Company::create(['actividad' => 'Caballería']);
        Company::create(['actividad' => 'Artillería']);
        Company::create(['actividad' => 'Ingeniería']);
    }
}
