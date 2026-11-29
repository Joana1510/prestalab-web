<?php

namespace App\Policies;

use App\Models\Prestamo;
use App\Models\User;

class PrestamoPolicy
{
    // Todos los roles consultan préstamos e historial (con fotos)
    public function viewAny(User $user): bool
    {
        return $user->activo;
    }

    public function view(User $user, Prestamo $prestamo): bool
    {
        return $user->activo;
    }

    // Administrador y Laboratorista registran préstamos
    public function create(User $user): bool
    {
        return $user->activo && ($user->esAdmin() || $user->esLaboratorista());
    }

    // ... y devoluciones. Consulta nunca.
    public function devolver(User $user, Prestamo $prestamo): bool
    {
        return $user->activo && ($user->esAdmin() || $user->esLaboratorista());
    }
}