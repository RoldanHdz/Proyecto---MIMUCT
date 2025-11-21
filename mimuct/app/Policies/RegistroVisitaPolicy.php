<?php

namespace App\Policies;

use App\Models\RegistroVisita;
use App\Models\User;
use Illuminate\Auth\Access\Response;

/**
 * RegistroVisitaPolicy
 *
 * Define las reglas de autorización para gestionar los modelos de RegistroVisita.
 */
class RegistroVisitaPolicy
{
    /**
     * Intercepta todas las comprobaciones de autorización.
     * Otorga acceso total (super-admin) al rol 'Director' para
     * saltarse todas las demás reglas de esta política.
     */
    public function before(User $user, string $ability): bool|null
    {
        if ($user->rol === 'Director') {
            return true;
        }
        return null; // Devuelve null para continuar con la regla específica
    }

    /**
     * Determina si un usuario puede actualizar (finalizar) un registro de visita.
     * Esta regla solo se aplica a roles que NO sean 'Director' (ej. 'Personal').
     */
    public function update(User $user, RegistroVisita $registroVisita): bool
    {
        // Un usuario 'Personal' solo puede actualizar (finalizar) sus propios registros.
        return $user->id === $registroVisita->user_id;
    }

    /**
     * Determina si un usuario puede eliminar un registro de visita.
     * Esta regla solo se aplica a roles que NO sean 'Director' (ej. 'Personal').
     */
    public function delete(User $user, RegistroVisita $registroVisita): bool
    {
        // Un usuario 'Personal' SÍ puede eliminar sus propios registros.
        // (El Director ya fue aprobado por el método 'before()').
        return $user->id === $registroVisita->user_id;
    }

}