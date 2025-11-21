<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Modelo InformacionMuseo
 *
 * Representa la información general del museo (Misión, Visión, etc.).
 * Esta tabla está diseñada para tener un único registro (Singleton) con id=1.
 */
class InformacionMuseo extends Model
{
    use HasFactory;

    /**
     * El nombre de la tabla asociada con el modelo.
     *
     * @var string
     */
    protected $table = 'informacion_museo';

    /**
     * Los atributos que SÍ se pueden asignar masivamente.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'mision',
        'vision',
        'direccion',
        'telefono',
        'horario',
    ];

    /**
     * Indica si el modelo debe tener timestamps (created_at, updated_at).
     *
     * @var bool
     */
    public $timestamps = false; // Esta tabla de configuración no necesita timestamps.
}