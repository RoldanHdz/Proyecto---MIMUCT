<?php

namespace App\View\Components\Public;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use App\Models\InformacionMuseo; // Importa el modelo

class Footer extends Component
{
    /**
     * La información del museo (Misión, Visión, etc.).
     *
     * @var \App\Models\InformacionMuseo|null
     */
    public $informacion;

    /**
     * Crea una nueva instancia del componente.
     * Busca automáticamente la información del museo
     * y la prepara para la vista del componente.
     */
    public function __construct()
    {
        // Busca el primer (y único) registro de información del museo
        // y lo asigna a la propiedad pública '$informacion'.
        $this->informacion = InformacionMuseo::first();
    }

    /**
     * Obtiene la vista/contenido que representa al componente.
     */
    public function render(): View|Closure|string
    {
        // Esto le dice al componente que use el archivo que creamos en el paso 2
        return view('components.public.footer');
    }
}