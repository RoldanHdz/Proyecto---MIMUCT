<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modelo Atraccion
 *
 * Representa una atracción (ej. exhibición interactiva, punto de interés)
 * que se encuentra dentro de una Sala.
 */
class Atraccion extends Model
{
    use HasFactory;

    /**
     * El nombre de la tabla asociada con el modelo.
     *
     * @var string
     */
    protected $table = 'atracciones';

    /**
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'sala_id',
        'nombre',
        'descripcion',
        'imagen_url',
        'ubicacion',
    ];

    /**
     * Define la relación inversa: Una Atracción pertenece a una Sala.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function sala(): BelongsTo
    {
        return $this->belongsTo(Sala::class);
    }
}