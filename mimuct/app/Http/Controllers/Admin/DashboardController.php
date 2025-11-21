<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sala;
use App\Models\Pieza;
use App\Models\Evento;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    /**
     * Muestra el panel principal de administración (dashboard).
     * Recopila estadísticas para las tarjetas de resumen).
     */
    public function index()
    {
        // Contadores generales
        $salaCount = Sala::count();
        $piezaCount = Pieza::count();
        
        // Contador específico:
        // Cuenta solo eventos visibles, pendientes y que aún no han ocurrido (desde hoy en adelante).
        $eventosPendientesCount = Evento::where('estado', 'pendiente')
                                          ->where('is_visible', 1)
                                          ->whereDate('fecha_evento', '>=', Carbon::today())
                                          ->count();
        
        // Pasa todas las variables de contadores a la vista
        return view('admin.dashboard', compact(
            'salaCount', 
            'piezaCount', 
            'eventosPendientesCount'
        ));
    }
}