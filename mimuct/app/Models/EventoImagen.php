<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modelo EventoImagen
 *
 * Representa una única imagen de la galería de un Evento 'realizado'.
 * Está directamente asociada a un Evento.
 */
class EventoImagen extends Model
{
    use HasFactory;

    /**
     * El nombre de la tabla asociada con el modelo.
     *
     * @var string
     */
    protected $table = 'evento_imagenes';

    /**
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'evento_id',
        'imagen_url',
        'orden', // Para definir el orden de las imágenes en la galería
    ];

    /**
     * Indica si el modelo debe tener timestamps (created_at, updated_at).
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * Define la relación inversa: Una Imagen pertenece a un Evento.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function evento(): BelongsTo
    {
        return $this->belongsTo(Evento::class);
    }
}