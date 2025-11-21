<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\DB;

class CountPageVisit
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Incrementa el contador de visitas para la página 'home' en la tabla 'site_visits'.
        // Se utiliza updateOrInsert para asegurar que el registro exista.
        DB::table('site_visits')
            ->updateOrInsert(
                ['page_identifier' => 'home'], // Condición de búsqueda
                ['visit_count' => DB::raw('visit_count + 1')] // Valor a incrementar o insertar
            );

        // Permite que la petición continúe hacia el controlador
        return $next($request);
    }
}