<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modelo ProcedenciaVisita
 *
 * Representa un único lugar de procedencia
 * asociado a un RegistroVisita.
 */
class ProcedenciaVisita extends Model
{
    use HasFactory;

    /**
     * El nombre de la tabla asociada con el modelo.
     *
     * @var string
     */
    protected $table = 'procedencias_visitas';

    /**
     *
     * @var array<int, string>
     */
    protected $fillable = ['registro_visita_id', 'nombre_lugar'];

    /**
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * Define la relación inversa: Una Procedencia pertenece a un Registro de Visita.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function registroVisita(): BelongsTo
    {
        return $this->belongsTo(RegistroVisita::class);
    }
}