<?php

namespace App\Http\Controllers;

use App\Models\Pieza; 
use Illuminate\Http\Request;
use App\Models\InformacionMuseo;
use App\Models\Evento;
use App\Models\Sala; 
use App\Models\Atraccion;
use Carbon\Carbon;

class PublicController extends Controller
{
    /**
     * Muestra la página de inicio pública.
     * Carga la información del museo, eventos destacados y la lista de salas.
     */
    public function home()
    {
        // Información general (Misión, Visión, etc.)
        $informacion = InformacionMuseo::first();

        // Próximos 3 eventos (pendientes, visibles, futuros)
        $eventosPendientes = Evento::where('estado', 'pendiente')
                            ->where('is_visible', 1)
                            ->whereDate('fecha_evento', '>=', Carbon::today())
                            ->orderBy('fecha_evento', 'asc')
                            ->take(3)
                            ->get();
                            
        // Últimos 3 eventos realizados (visibles, con galería)
        $eventosRealizados = Evento::where('estado', 'realizado')
                            ->where('is_visible', 1)
                            ->orderBy('fecha_evento', 'desc') 
                            ->take(3) 
                            ->with('imagenes') 
                            ->get();

        // Todas las salas
        $salas = Sala::all();

        return view('Publico.home', compact('informacion', 'eventosPendientes', 'eventosRealizados', 'salas'));
    }


    /**
     * Muestra la página de índice de todas las salas.
     */
    public function salasIndex()
    {
        // Información general (para el layout/footer)
        $informacion = InformacionMuseo::first();
        
        // Cargar todas las salas, ordenadas por ID (orden de recorrido)
        $salas = Sala::orderBy('id', 'asc')->get();

        return view('Publico.salas.index', compact('informacion', 'salas'));
    }


    /**
     * Muestra la página de índice de todas las atracciones.
     */
    public function atraccionesIndex()
    {
        // Información general (para el layout/footer)
        $informacion = InformacionMuseo::first();
        
        // Cargar todas las atracciones, ordenadas por ID
        $atracciones = Atraccion::orderBy('id', 'asc')->get();

        return view('Publico.atracciones.index', compact('informacion', 'atracciones'));
    }

    /**
     * Muestra la página de índice de todos los eventos (pendientes y realizados).
     * También genera una lista de imágenes aleatorias para el fondo.
     */
    public function eventosIndex()
    {
        // 1. Obtener todos los eventos pendientes y visibles
        $eventosPendientes = Evento::where('estado', 'pendiente')
                                ->where('is_visible', 1)
                                ->whereDate('fecha_evento', '>=', Carbon::today())
                                ->orderBy('fecha_evento', 'asc')
                                ->get();

        // 2. Obtener todos los eventos realizados y visibles (con sus galerías)
        $eventosRealizados = Evento::with('imagenes') 
                                ->where('estado', 'realizado')
                                ->where('is_visible', 1)
                                ->orderBy('fecha_evento', 'desc')
                                ->get();

        // --- Lógica para el fondo aleatorio de la página ---

        // 3. Recolectar URLs de flyers de eventos pendientes
        $flyerUrls = $eventosPendientes->pluck('flyer_url')->filter();

        // 4. Recolectar todas las URLs de las galerías de eventos realizados
        $realizadosUrls = $eventosRealizados->pluck('imagenes')->flatten()->pluck('imagen_url')->filter();

        // 5. Combinar todas las URLs,y aleatoriamente tomar algunas para el fondo
        $allUrls = $flyerUrls->merge($realizadosUrls);
        $backgroundImages = $allUrls->shuffle()->take(7);
        
        // --- Fin de la lógica del fondo ---

        // 6. Pasar los datos a la vista
        return view('Publico.eventos.index', compact(
            'eventosPendientes', 
            'eventosRealizados', 
            'backgroundImages'
        ));
    }

    /**
     * Muestra la página de detalle de una sala.
     * Carga solo las piezas y atracciones asociadas a esa sala.
     */
    public function salaShow(Sala $sala)
    {
        // 1. Cargar las relaciones de la sala, PERO
        //    filtrar las piezas para mostrar solo las que 'is_visible' = true.
        $sala->load([
            'piezas' => function ($query) {
                // Solo trae las piezas donde 'is_visible' es true (1)
                $query->where('is_visible', 1);
            }, 
            'atracciones' // Carga todas las atracciones
        ]);
        
        // 2. Información general (para el layout/footer)
        $informacion = InformacionMuseo::first();

        // 3. Pasa la sala (con sus relaciones ya filtradas) a la vista
        return view('Publico.salas.show', compact('sala', 'informacion'));
    }

    
    /**
     * Muestra la vista principal del escáner QR.
     */
    public function escaner()
    {
        // Información general (para el layout/footer)
        $informacion = InformacionMuseo::first();
        
        return view('Publico.escaner', compact('informacion'));
    }

    /**
     * Busca una pieza por su número de inventario y la devuelve como JSON.
     * Utilizado por la funcionalidad del escáner QR.
     */
    public function getPiezaData($numero_inventario)
    {
        // Busca la pieza por su N° de inventario y carga su sala.
        // Nota: Esta función ignora 'is_visible' a propósito,
        // ya que es para el escáner QR, que debe funcionar siempre.
        $pieza = Pieza::where('numero_inventario', $numero_inventario)
                          ->with('sala') // Carga la información de la sala a la que pertenece
                          ->first();

        if ($pieza) {
            // Si la encontramos, la devolvemos como JSON
            return response()->json($pieza);
        }

        // Si no, devolvemos un error 404 (No Encontrado)
        return response()->json(['error' => 'Pieza no encontrada'], 404);
    }
}