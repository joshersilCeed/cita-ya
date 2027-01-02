<?php

use App\Http\Controllers\Admin\CitaController;
use App\Http\Controllers\Admin\ClienteController;
use App\Http\Controllers\Admin\ExcepcionAgendaController;
use App\Http\Controllers\Admin\HorarioSemanalController;
use App\Http\Controllers\Admin\MiCuentaController;
use App\Http\Controllers\Admin\ServicioController;
use App\Http\Controllers\AgendaController;
use Illuminate\Support\Facades\Route;

// Rutas públicas
Route::get('/', [AgendaController::class, 'index'])->name('home');
Route::view('/privacidad', 'privacidad')->name('privacidad');

// Rutas de administración
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::redirect('/', '/admin/citas');

    Route::resource('servicios', ServicioController::class)->only(['index', 'edit']);
    Route::resource('horario-semanal', HorarioSemanalController::class)->only(['index', 'edit']);
    Route::resource('excepciones-agenda', ExcepcionAgendaController::class)->only(['index', 'edit']);
    Route::resource('clientes', ClienteController::class)->only(['index', 'edit']);
    Route::resource('citas', CitaController::class)->only(['index', 'show']);

    Route::get('/mi-cuenta', [MiCuentaController::class, 'show'])->name('mi-cuenta.show');
});
