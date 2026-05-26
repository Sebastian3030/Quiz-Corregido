@echo off
cd /d "c:\Users\Sebastian palacios\Downloads\examen-laravel"
echo ========================================
echo EJECUTANDO MIGRACIONES Y SEEDERS
echo ========================================
echo.
php artisan migrate:fresh --seed --force
echo.
echo ========================================
echo MIGRACIONES COMPLETADAS
echo ========================================
pause
