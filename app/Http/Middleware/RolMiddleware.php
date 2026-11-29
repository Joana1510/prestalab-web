<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RolMiddleware
{
    /** Uso: ->middleware('rol') (solo valida cuenta activa) o ->middleware('rol:administrador,laboratorista') */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'No autenticado.'], 401);
            }
            return redirect()->route('login');
        }

        if (! $user->activo) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Cuenta desactivada.'], 403);
            }
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['email' => 'Tu cuenta está desactivada. Contacta al administrador.']);
        }

        if ($roles && ! in_array($user->rol, $roles, true)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'No tienes permiso para esta acción.'], 403);
            }
            abort(403, 'No tienes permiso para realizar esta acción.');
        }

        return $next($request);
    }
}