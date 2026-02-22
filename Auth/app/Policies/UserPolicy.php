<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;

class UserPolicy
{

    public function view(?User $userAuth, User $userRequest): bool
    {
        if (!$userAuth) {
            return false;
        }

        return $userAuth->cod_usuario === $userRequest->cod_usuario || $userAuth->roles->nombre_rol === 'administrador';

    }

    public function create(?User $userAuth, string $newUserRole): bool
    {
        // Solo un administrador autenticado puede crear otro administrador
        if ($newUserRole === 'administrador') {
            return $userAuth && $userAuth->roles->nombre_rol === 'administrador';
        }

        // Cualquier otro usuario se puede crear sin autenticación
        return true;
    }

    public function update(?User $userAuth, User $userRequest): bool
    {
        if (!$userAuth) {
            return false;
        }

        if ($userRequest->roles->nombre_rol === 'administrador') {
            return $userAuth->roles->nombre_rol === 'administrador';
        }

        return $userAuth->cod_usuario === $userRequest->cod_usuario || $userAuth->roles->nombre_rol === 'administrador';
    }

    public function delete(?User $userAuth, User $userRequest): bool
    {
        if (!$userAuth) {
            return false;
        }

        return $userAuth->roles->nombre_rol === 'administrador';
    }
}
