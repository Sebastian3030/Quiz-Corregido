<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ConsultasController;

Route::get('/', function () {
    return view('welcome');
});



Route::get('/soldado', [ConsultasController::class, 'soldado']);
Route::get('/cuartel', [ConsultasController::class, 'cuartel']);
Route::get('/servicio', [ConsultasController::class, 'servicio']);
Route::get('/cuerpo', [ConsultasController::class, 'armyCorp']);
Route::get('/compañia', [ConsultasController::class, 'company']);



