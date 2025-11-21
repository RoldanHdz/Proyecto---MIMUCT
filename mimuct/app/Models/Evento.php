<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Modelo Evento
 *
 * Representa un evento del museo. Puede ser 'pendiente' (con flyer)
 * o 'realizado' (con una galería de imágenes).
 */
class Evento extends Model
{
    use HasFactory;

    /**
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'titulo',
        'descripcion',
        'fecha_evento',
        'estado',
        'flyer_url',
        'is_visible',
    ];

    /**
     * 
     *
     * @var array<string, string>
     */
    protected $casts = [
        'fecha_evento' => 'date',
        'is_visible' => 'boolean',
    ];

    /**
     * Define la relación: Un Evento (si está 'realizado') tiene muchas Imágenes.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function imagenes(): HasMany
    {
        return $this->hasMany(EventoImagen::class);
    }
}