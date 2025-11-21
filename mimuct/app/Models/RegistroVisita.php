<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modelo RegistroVisita
 *
 * Representa un único grupo de visitantes registrado por el personal.
 * Contiene el desglose demográfico (adultos, menores, género) y
 * las horas de inicio/fin de la visita.
 */
class RegistroVisita extends Model
{
    use HasFactory;

    /**
     * El nombre de la tabla asociada con el modelo.
     *
     * @var string
     */
    protected $table = 'registros_visitas';

    /**
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'total_visitantes',
        'menores_edad',
        'adultos',
        'mujeres',
        'hombres',
        'foto_url',
        'hora_inicio',
        'hora_fin',
        'status',
    ];

    /**
     * Los atributos que deben ser "casteados" a tipos nativos.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'hora_inicio' => 'datetime',
        'hora_fin' => 'datetime',
        'hombres' => 'integer',
        'mujeres' => 'integer',
    ];

    /**
     * Define la relación: Un Registro de Visita tiene muchas Procedencias.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function procedencias(): HasMany
    {
        // Se especifica la clave foránea 'registro_visita_id' para mayor claridad
        return $this->hasMany(ProcedenciaVisita::class, 'registro_visita_id');
    }

    /**
     * Define la relación inversa: Un Registro de Visita pertenece a un Usuario (quien lo registró).
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}