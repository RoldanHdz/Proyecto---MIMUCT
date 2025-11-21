<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProcedenciaVisita;
use App\Models\RegistroVisita;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use PDF; // barryvdh/laravel-dompdf

class ReporteController extends Controller
{
    /**
     * Muestra la vista principal del generador de reportes.
     */
    public function index()
    {
        return view('admin.reportes.index');
    }

    /**
     * Procesa la solicitud (vía AJAX) para generar los datos de las gráficas.
     * Recibe un 'date_range' y devuelve un JSON con todas las métricas calculadas.
     */
    public function generarReporte(Request $request)
    {
        // Validación y procesamiento del rango de fechas
        $request->validate(['date_range' => 'required|string']);
        $dates = explode(' a ', $request->date_range);
        $startDate = Carbon::parse(trim($dates[0]))->startOfDay();
        $endDate = isset($dates[1]) ? Carbon::parse(trim($dates[1]))->endOfDay() : $startDate->copy()->endOfDay();

        // 1. Gráfica: Visitantes por Día
        $visitantesPorDia = RegistroVisita::whereBetween('hora_inicio', [$startDate, $endDate])
            ->groupBy('date')->orderBy('date', 'ASC')
            ->get([ DB::raw('DATE(hora_inicio) as date'), DB::raw('SUM(total_visitantes) as total') ])
            ->pluck('total', 'date');

        // 2. Gráfica: Comparativa Género
        $comparativaGenero = RegistroVisita::whereBetween('hora_inicio', [$startDate, $endDate])
            ->select( DB::raw('SUM(hombres) as total_hombres'), DB::raw('SUM(mujeres) as total_mujeres') )->first();

        // 3. Gráfica: Comparativa Edades
        $comparativaEdades = RegistroVisita::whereBetween('hora_inicio', [$startDate, $endDate])
            ->select( DB::raw('SUM(adultos) as total_adultos'), DB::raw('SUM(menores_edad) as total_menores') )->first();

        // 4. Tabla: Top Procedencias
        $tablaProcedencias = ProcedenciaVisita::whereHas('registroVisita', function ($query) use ($startDate, $endDate) {
            $query->whereBetween('hora_inicio', [$startDate, $endDate]);
        })->groupBy('nombre_lugar')->select('nombre_lugar', DB::raw('count(*) as total_grupos'))
        ->orderBy('total_grupos', 'desc')->get();

        // 5. Gráfica: Afluencia por Día de la Semana
        $visitasPorSemanaQuery = RegistroVisita::whereBetween('hora_inicio', [$startDate, $endDate])
            ->select(DB::raw('DAYOFWEEK(hora_inicio) as dia_semana'), DB::raw('SUM(total_visitantes) as total'))
            ->groupBy('dia_semana')->orderBy('dia_semana', 'asc')->get();
        
        // Mapeo de los resultados de la consulta a un array legible
        $visitasPorSemana = ['Domingo' => 0, 'Lunes' => 0, 'Martes' => 0, 'Miércoles' => 0, 'Jueves' => 0, 'Viernes' => 0, 'Sábado' => 0];
        $diasMap = [1 => 'Domingo', 2 => 'Lunes', 3 => 'Martes', 4 => 'Miércoles', 5 => 'Jueves', 6 => 'Viernes', 7 => 'Sábado'];
        foreach ($visitasPorSemanaQuery as $resultado) {
            $visitasPorSemana[$diasMap[$resultado->dia_semana]] = $resultado->total;
        }

        // 6. Gráfica: Afluencia por Mes (si el rango abarca varios meses)
        $visitasPorMesQuery = RegistroVisita::whereBetween('hora_inicio', [$startDate, $endDate])
            ->select(DB::raw('YEAR(hora_inicio) as anio'), DB::raw('MONTH(hora_inicio) as mes'), DB::raw('SUM(total_visitantes) as total'))
            ->groupBy('anio', 'mes')->orderBy('anio', 'asc')->orderBy('mes', 'asc')->get();
        
        // Mapeo de los resultados a un array legible
        $visitasPorMes = [];
        foreach ($visitasPorMesQuery as $resultado) {
            $etiqueta = Carbon::createFromDate($resultado->anio, $resultado->mes)->translatedFormat('F Y');
            $visitasPorMes[$etiqueta] = $resultado->total;
        }

        // 7. Gráfica: Intervalos de Duración de Visita
        $duracionIntervalos = RegistroVisita::whereBetween('hora_inicio', [$startDate, $endDate])
            ->whereNotNull('hora_fin')
            ->select(
                DB::raw("CASE 
                            WHEN TIMESTAMPDIFF(MINUTE, hora_inicio, hora_fin) <= 15 THEN '0-15 min'
                            WHEN TIMESTAMPDIFF(MINUTE, hora_inicio, hora_fin) <= 30 THEN '16-30 min'
                            WHEN TIMESTAMPDIFF(MINUTE, hora_inicio, hora_fin) <= 45 THEN '31-45 min'
                            WHEN TIMESTAMPDIFF(MINUTE, hora_inicio, hora_fin) <= 60 THEN '46-60 min'
                            WHEN TIMESTAMPDIFF(MINUTE, hora_inicio, hora_fin) <= 90 THEN '61-90 min'
                            WHEN TIMESTAMPDIFF(MINUTE, hora_inicio, hora_fin) <= 120 THEN '91-120 min'
                            WHEN TIMESTAMPDIFF(MINUTE, hora_inicio, hora_fin) <= 180 THEN '121-180 min'
                            ELSE '180+ min'
                        END as intervalo"),
                DB::raw('count(*) as total')
            )
            ->groupBy('intervalo')
            // Ordena los intervalos en el orden lógico, no alfabético
            ->orderByRaw("FIELD(intervalo, '0-15 min', '16-30 min', '31-45 min', '46-60 min', '61-90 min', '91-120 min', '121-180 min', '180+ min')")
            ->pluck('total', 'intervalo');

        // Devolver todos los datos compilados como JSON
        return response()->json([
            'visitantesPorDia' => $visitantesPorDia, 'comparativaGenero' => $comparativaGenero,
            'comparativaEdades' => $comparativaEdades, 'tablaProcedencias' => $tablaProcedencias,
            'visitasPorSemana' => $visitasPorSemana, 'visitasPorMes' => $visitasPorMes,
            'duracionIntervalos' => $duracionIntervalos,
        ]);
    }


    /**
     * Genera un reporte en PDF combinando datos estadísticos, gráficas (imágenes Base64 extraidas de las gráficas del metodo anterior)
     * y la tabla de detalle de registros.
     */
    public function exportarPDF(Request $request)
    {
        // 1. Validación y procesamiento de fechas
        $request->validate(['date_range' => 'required|string']);
        $dates = explode(' a ', $request->date_range);
        $startDate = Carbon::parse(trim($dates[0]))->startOfDay();
        $endDate = isset($dates[1]) ? Carbon::parse(trim($dates[1]))->endOfDay() : $startDate->copy()->endOfDay();

        // 2. Obtener imágenes (Base64) de las gráficas desde el request
        $charts = [
            'chart1' => $request->input('chart1'), 'chart2' => $request->input('chart2'),
            'chart3' => $request->input('chart3'), 'chart4' => $request->input('chart4'),
            'chart5' => $request->input('chart5'), 'chart6' => $request->input('chart6'),
        ];
        
        // 3. Consultas para las estadísticas (kpis, tablas)
        $tablaProcedencias = ProcedenciaVisita::whereHas('registroVisita', function ($query) use ($startDate, $endDate) {
                $query->whereBetween('hora_inicio', [$startDate, $endDate]);
            })->groupBy('nombre_lugar')->select('nombre_lugar', DB::raw('count(*) as total_grupos'))
            ->orderBy('total_grupos', 'desc')->get();
        
        $visitasHomepage = DB::table('site_visits')->where('page_identifier', 'home')->value('visit_count') ?? 0;
        
        $visitantesRegistradosDetalle = RegistroVisita::whereBetween('hora_inicio', [$startDate, $endDate])
            ->selectRaw('SUM(total_visitantes) as total, SUM(adultos) as adultos, SUM(menores_edad) as menores, SUM(hombres) as hombres, SUM(mujeres) as mujeres')
            ->first();
        
        $diasMayorAfluencia = RegistroVisita::whereBetween('hora_inicio', [$startDate, $endDate])
            ->selectRaw('DATE(hora_inicio) as dia, SUM(total_visitantes) as total_dia')
            ->groupBy('dia')->orderByDesc('total_dia')->limit(3)->get();
        
        // 4. Obtener todos los registros para la tabla de detalle
        $registros = RegistroVisita::with('user', 'procedencias')
            ->whereBetween('hora_inicio', [$startDate, $endDate])
            ->orderBy('hora_inicio', 'desc')
            ->get();

        // 5. Preparar el array de datos para la vista PDF
        $data = [
            'registros' => $registros,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'charts' => $charts,
            'tablaProcedencias' => $tablaProcedencias,
            'visitasHomepage' => $visitasHomepage,
            'visitantesRegistradosDetalle' => $visitantesRegistradosDetalle,
            'diasMayorAfluencia' => $diasMayorAfluencia,
        ];

        // 6. Generar el PDF usando dompdf
        
        // Carga la vista blade con los datos
        $pdf = PDF::loadView('admin.reportes.pdf', $data);
        
        // Establece el tamaño y orientación del papel
        $pdf->setPaper('Letter', 'portrait');

        // Descarga el archivo
        return $pdf->download('reporte-de-visitas-'.$startDate->format('Y-m-d').'-a-'.$endDate->format('Y-m-d').'.pdf');
    }
}