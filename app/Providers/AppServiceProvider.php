<?php

namespace App\Providers;

use App\Models\Bitacora;
use App\Models\User;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // ---- Gates (permisos generales) ----
        Gate::define('gestionar-usuarios', fn (User $u) => $u->activo && $u->esAdmin());
        Gate::define('registrar-prestamos', fn (User $u) => $u->activo && ($u->esAdmin() || $u->esLaboratorista()));
        Gate::define('ver-reportes', fn (User $u) => $u->activo);

        // ---- Bitácora de accesos ----
        Event::listen(Login::class, function (Login $e) {
            Bitacora::registrar('login', 'Inicio de sesión', $e->user->id);
        });

        Event::listen(Logout::class, function (Logout $e) {
            if ($e->user) {
                Bitacora::registrar('logout', 'Cierre de sesión', $e->user->id);
            }
        });

        Event::listen(Failed::class, function (Failed $e) {
            Bitacora::registrar('login_fallido', 'Intento fallido: '.($e->credentials['email'] ?? 'desconocido'), $e->user?->id);
        });
    }
}