<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Sala;

class Pieza extends Model
{
    //

    protected $table = 'piezas';
    
     protected $fillable = [
        'sala_id',
        'numero_inventario',
        'nombre',
        'descripcion',
        'imagen_url',
        'video_url',
        'is_visible',
    ];
    
    protected $guarded = [];
    
    protected $casts = [
        'is_visible' => 'boolean',
    ];

    /**
     * Define la relación inversa: Una Pieza pertenece a una Sala.
     */
    public function sala(): BelongsTo
    {
        return $this->belongsTo(Sala::class);
    }

    /**
     * El método "booted" del modelo.
     * Se ejecuta automáticamente cuando el modelo es inicializado.
     */
    protected static function booted(): void
    {
        // Se ejecuta JUSTO ANTES de que un nuevo registro sea creado
        static::creating(function (Pieza $pieza) {
            
            // 1. Se revisa si el usuario ya escribió un número manualmente
            if (empty($pieza->numero_inventario)) {
                
                // Si está vacío, generamos uno.
                // Buscamos la última pieza creada (por ID)
                $lastPiece = Pieza::orderBy('id', 'desc')->first();
                
                // Calculo del siguiente ID
                $nextId = $lastPiece ? $lastPiece->id + 1 : 1;
                
                // Creación de un número formateado
                $prefix = 'INV--';
                $paddedId = str_pad($nextId, 4, '0', STR_PAD_LEFT); // 4 dígitos, rellena con 0
                
                $pieza->numero_inventario = $prefix . $paddedId;
                
                while (Pieza::where('numero_inventario', $pieza->numero_inventario)->exists()) {
                    $nextId++;
                    $paddedId = str_pad($nextId, 4, '0', STR_PAD_LEFT);
                    $pieza->numero_inventario = $prefix . $paddedId;
                }
            }
        });
    }
    
}
