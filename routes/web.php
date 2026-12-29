<?php

use App\Http\Controllers\Admin\CitaMockController;
use App\Http\Controllers\Admin\ClienteMockController;
use App\Http\Controllers\Admin\ExcepcionAgendaMockController;
use App\Http\Controllers\Admin\HorarioSemanalMockController;
use App\Http\Controllers\Admin\MiCuentaMockController;
use App\Http\Controllers\Admin\ServicioMockController;
use App\Http\Controllers\AgendaMockController;
use Illuminate\Support\Facades\Route;

// ============================================================================
// TODO: Al activar los controladores Eloquent, actualizar en todas las vistas
// afectadas el atributo `nombre` -> `name` del modelo User (mapeado desde el
// mock a la columna estándar `name` de Laravel).
// TODO: Pendiente de implementar Admin\CitaController y AgendaController
// cuando se migre la tabla pivote de citas y servicios (mock-cita-servicio.php).
// ============================================================================

// Rutas públicas
Route::get('/', [AgendaMockController::class, 'index'])->name('home');
Route::view('/privacidad', 'privacidad')->name('privacidad');

// Rutas de administración
Route::prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/citas');

    Route::resource('servicios', ServicioMockController::class)->only(['index', 'edit']);
    Route::resource('horario-semanal', HorarioSemanalMockController::class)->only(['index', 'edit']);
    Route::resource('excepciones-agenda', ExcepcionAgendaMockController::class)->only(['index', 'edit']);
    Route::resource('clientes', ClienteMockController::class)->only(['index', 'edit']);
    Route::resource('citas', CitaMockController::class)->only(['index', 'show']);

    Route::get('/mi-cuenta', [MiCuentaMockController::class, 'show'])->name('mi-cuenta.show');
});
