<?php
// Script de verificación - Ejecutar desde la raíz del proyecto
// php verify_setup.php

echo "\n========================================\n";
echo "VERIFICACIÓN DE CONFIGURACIÓN\n";
echo "========================================\n\n";

// Cargar autoloader de Composer
require_once 'vendor/autoload.php';

// Cargar la aplicación Laravel
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);

// Ejecutar migraciones
echo "1️⃣  Ejecutando migraciones...\n";
try {
    \Illuminate\Support\Facades\Artisan::call('migrate:fresh', ['--seed' => true, '--force' => true]);
    echo "✅ Migraciones ejecutadas correctamente\n\n";
} catch (\Exception $e) {
    echo "❌ Error en migraciones: " . $e->getMessage() . "\n\n";
}

// Verificar datos en la base de datos
echo "2️⃣  Verificando datos cargados...\n\n";

use App\Models\ArmyCorp;
use App\Models\Quarter;
use App\Models\Company;
use App\Models\Service;
use App\Models\Soldier;
use App\Models\SoldierService;

$tables = [
    'ArmyCorp' => ArmyCorp::class,
    'Quarter' => Quarter::class,
    'Company' => Company::class,
    'Service' => Service::class,
    'Soldier' => Soldier::class,
    'SoldierService' => SoldierService::class,
];

foreach ($tables as $name => $class) {
    $count = $class::count();
    echo "   📊 $name: $count registros\n";
}

// Verificar relaciones
echo "\n3️⃣  Verificando relaciones...\n\n";

$soldier = Soldier::first();
if ($soldier) {
    echo "   👤 Soldado encontrado: {$soldier->nombre} {$soldier->apellido}\n";
    echo "   🏢 Cuerpo: " . ($soldier->armyCorp?->denominacion ?? 'N/A') . "\n";
    echo "   🏠 Cuartel: " . ($soldier->quarter?->nombre ?? 'N/A') . "\n";
    echo "   💼 Compañía: " . ($soldier->company?->actividad ?? 'N/A') . "\n";
    echo "   ✈️  Servicios: " . $soldier->services->count() . " servicios asignados\n";
}

echo "\n========================================\n";
echo "✅ VERIFICACIÓN COMPLETADA\n";
echo "========================================\n";
echo "\nRutas disponibles:\n";
echo "  - GET /soldado\n";
echo "  - GET /cuartel\n";
echo "  - GET /servicio\n";
echo "  - GET /cuerpo\n";
echo "  - GET /compañia\n";
echo "\n";
