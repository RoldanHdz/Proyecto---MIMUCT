<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str; 
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Modelo Sala
 *
 * Representa una sala de exhibición en el museo.
 * Utiliza HasSlug para generar URLs entendibles.
 */
class Sala extends Model
{
    use HasFactory;
    use HasSlug; // Importa el trait HasSlug para manejo de slugs

    /**
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nombre',
        'descripcion',
        'imagen_url',
        'video_url',
        'imagen_360_url',
    ];

    /**
     * Configura las opciones para generar el 'slug'.
     *
     * @return \Spatie\Sluggable\SlugOptions
     */
    public function getSlugOptions() : SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('nombre') // Genera el slug a partir del campo 'nombre'
            ->saveSlugsTo('slug')         // Lo guarda en el campo 'slug'
            ->slugsShouldBeNoLongerThan(100)
            ->doNotGenerateSlugsOnUpdate(); // No regenera el slug si el nombre cambia
    }

    /**
     * Define la "llave de ruta" del modelo.
     * Le dice a Laravel que use el 'slug' en lugar del 'id' para
     * encontrar la Sala en las rutas (Route Model Binding).
     *
     * @return string
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }


    // --- Relaciones ---

    /**
     * Define la relación: Una Sala tiene muchas Piezas.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function piezas(): HasMany
    {
        return $this->hasMany(Pieza::class);
    }

    /**
     * Define la relación: Una Sala tiene muchas Atracciones.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function atracciones(): HasMany
    {
        return $this->hasMany(Atraccion::class);
    }
    
    // --- Accessors (Funciones de Atributos) ---
    
    /**
     * [Accessor]
     * Convierte una URL de Kuula (share/collection o post) al formato 'embed'.
     * Si no es una URL de Kuula reconocida, devuelve la URL original.
     * * Se accede en las vistas como: $sala->embed_360_url
     * * @return string|null
     */
    public function getEmbed360UrlAttribute(): ?string 
    {
        if (!$this->imagen_360_url) {
            return null;
        }
        
        // Comprueba si la URL contiene los patrones de 'share' de Kuula
        if (Str::contains($this->imagen_360_url, ['/share/collection/', '/post/'])) {
            // Reemplaza los patrones de 'share' por 'embed'
            $embedUrl = Str::replace(
                ['/share/collection/', '/post/'], 
                ['/embed/', '/embed/'], 
                $this->imagen_360_url
            );
            // Limpia cualquier parámetro que pueda romper el embed
            return Str::before($embedUrl, '?');
        }

        // Si no es una URL de Kuula, devuelve el valor original
        return $this->imagen_360_url;
    }
}