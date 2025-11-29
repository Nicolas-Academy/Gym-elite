<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientesController;
use App\Http\Controllers\EntrenadoresController;
use App\Http\Controllers\TipoEntrenamientoController;
use App\Http\Controllers\ReservasController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/clientes', [ClientesController::class, 'index'])->name('clientes.index');
Route::get('/entrenadores', [EntrenadoresController::class, 'index'])->name('entrenadores.index');
Route::get('/tipo_entrenamientos', [TipoEntrenamientoController::class, 'index']);
Route::get('/reservas', [ReservasController::class, 'index'])->name('reservas.index');
