<?php

namespace App\Policies;

use App\Models\Solicitante;
use App\Models\User;

class SolicitantePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->activo;
    }

    // Administrador y Laboratorista dan de alta y editan solicitantes
    public function create(User $user): bool
    {
        return $user->activo && ($user->esAdmin() || $user->esLaboratorista());
    }

    public function update(User $user, Solicitante $solicitante): bool
    {
        return $user->activo && ($user->esAdmin() || $user->esLaboratorista());
    }

    // Solo el Administrador da de baja
    public function delete(User $user, Solicitante $solicitante): bool
    {
        return $user->activo && $user->esAdmin();
    }
}