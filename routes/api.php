<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\EquipoController;
use App\Http\Controllers\Api\V1\SolicitanteController;
use App\Http\Controllers\Api\V1\PrestamoController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    Route::post('auth/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

    Route::middleware(['auth:sanctum', 'rol'])->group(function () {
        Route::get('auth/me', [AuthController::class, 'me']);
        Route::post('auth/logout', [AuthController::class, 'logout']);

        // Préstamos: lectura todos los roles
Route::get('prestamos', [PrestamoController::class, 'index']);
Route::get('prestamos/{prestamo}', [PrestamoController::class, 'show'])->whereNumber('prestamo');
Route::get('prestamos/{prestamo}/foto/{tipo}', [PrestamoController::class, 'foto'])
    ->whereNumber('prestamo')->whereIn('tipo', ['salida', 'devolucion']);

// Registrar y devolver: administrador y laboratorista
Route::middleware('rol:administrador,laboratorista')->group(function () {
    Route::post('prestamos', [PrestamoController::class, 'store']);
    Route::post('prestamos/{prestamo}/devolucion', [PrestamoController::class, 'devolver'])->whereNumber('prestamo');
});
        // Lectura: todos los roles
        Route::get('equipos', [EquipoController::class, 'index']);
        Route::get('equipos/{equipo}', [EquipoController::class, 'show']);
        Route::get('solicitantes', [SolicitanteController::class, 'index']);
        Route::get('solicitantes/{solicitante}', [SolicitanteController::class, 'show']);

        // Equipos: escritura solo administrador
        Route::middleware('rol:administrador')->group(function () {
            Route::post('equipos', [EquipoController::class, 'store']);
            Route::put('equipos/{equipo}', [EquipoController::class, 'update']);
            Route::delete('equipos/{equipo}', [EquipoController::class, 'destroy']);
            Route::delete('solicitantes/{solicitante}', [SolicitanteController::class, 'destroy']);
        });

        // Solicitantes: alta/edición administrador y laboratorista
        Route::middleware('rol:administrador,laboratorista')->group(function () {
            Route::post('solicitantes', [SolicitanteController::class, 'store']);
            Route::put('solicitantes/{solicitante}', [SolicitanteController::class, 'update']);
        });
    });
});