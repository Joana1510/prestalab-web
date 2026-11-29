<?php

use App\Http\Controllers\EquipoController;
use App\Http\Controllers\PrestamoController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SolicitanteController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReporteController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware(['auth', 'rol'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ---- Equipos: escritura solo Administrador ----
    Route::middleware('rol:administrador')->group(function () {
        Route::resource('equipos', EquipoController::class)->except(['index', 'show']);
    });
    Route::resource('equipos', EquipoController::class)->only(['index', 'show']);

    // ---- Solicitantes: alta/edición Administrador y Laboratorista; baja solo Administrador ----
    Route::middleware('rol:administrador,laboratorista')->group(function () {
        Route::resource('solicitantes', SolicitanteController::class)->only(['create', 'store', 'edit', 'update']);
    });
    Route::delete('solicitantes/{solicitante}', [SolicitanteController::class, 'destroy'])
        ->middleware('rol:administrador')->name('solicitantes.destroy');
    Route::get('solicitantes', [SolicitanteController::class, 'index'])->name('solicitantes.index');

    // ---- Préstamos y devoluciones ----
    // Registrar: Administrador y Laboratorista
    Route::middleware('rol:administrador,laboratorista')->group(function () {
        Route::get('prestamos/crear', [PrestamoController::class, 'create'])->name('prestamos.create');
        Route::post('prestamos', [PrestamoController::class, 'store'])->name('prestamos.store');
        Route::get('prestamos/{prestamo}/devolver', [PrestamoController::class, 'devolver'])
            ->whereNumber('prestamo')->name('prestamos.devolver');
        Route::post('prestamos/{prestamo}/devolver', [PrestamoController::class, 'registrarDevolucion'])
            ->whereNumber('prestamo')->name('prestamos.devolucion');
        Route::get('prestamos/{prestamo}/comprobante', [PrestamoController::class, 'comprobante'])
            ->whereNumber('prestamo')->name('prestamos.comprobante');
    });
    // Consultar: todos los roles
    Route::get('prestamos', [PrestamoController::class, 'index'])->name('prestamos.index');
    Route::get('prestamos/{prestamo}', [PrestamoController::class, 'show'])
        ->whereNumber('prestamo')->name('prestamos.show');
    Route::get('prestamos/{prestamo}/foto/{tipo}', [PrestamoController::class, 'foto'])
        ->whereNumber('prestamo')->whereIn('tipo', ['salida', 'devolucion'])->name('prestamos.foto');
});

require __DIR__.'/auth.php';