<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Modelo User
 *
 * Representa a un usuario autenticable en el sistema.
 * Puede tener el rol de 'Director' o 'Personal'.
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'rol',
    ];

    /**
     * Los atributos que deben ocultarse para la serialización.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Obtiene los atributos que deben ser "casteados".
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed', // Usa el 'cast' moderno de 'hashed'
        ];
    }

    // --- Relaciones ---

    /**
     * Define la relación: Un Usuario puede registrar muchas Visitas.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function registrosVisita(): HasMany
    {
        return $this->hasMany(RegistroVisita::class);
    }

    // --- Funciones Helper de Rol ---

    /**
     * Verifica si el usuario tiene el rol de 'Director'.
     *
     * @return bool
     */
    public function isDirector(): bool
    {
        return $this->rol === 'Director';
    }

    /**
     * Verifica si el usuario tiene el rol de 'Personal'.
     *
     * @return bool
     */
    public function isPersonal(): bool
    {
        return $this->rol === 'Personal';
    }
}