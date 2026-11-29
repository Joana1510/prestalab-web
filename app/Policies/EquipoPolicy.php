<?php

namespace App\Policies;

use App\Models\Equipo;
use App\Models\User;

class EquipoPolicy
{
    // Todos los roles pueden consultar
    public function viewAny(User $user): bool
    {
        return $user->activo;
    }

    public function view(User $user, Equipo $equipo): bool
    {
        return $user->activo;
    }

    // Solo el Administrador modifica el inventario
    public function create(User $user): bool
    {
        return $user->activo && $user->esAdmin();
    }

    public function update(User $user, Equipo $equipo): bool
    {
        return $user->activo && $user->esAdmin();
    }

    public function delete(User $user, Equipo $equipo): bool
    {
        return $user->activo && $user->esAdmin();
    }
}