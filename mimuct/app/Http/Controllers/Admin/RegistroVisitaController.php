<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RegistroVisita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use App\Models\ProcedenciaVisita;
use Illuminate\Pagination\LengthAwarePaginator; 
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class RegistroVisitaController extends Controller
{
    use AuthorizesRequests;

    /**
     * Muestra la página principal de registros, que contiene dos listas:
     * 1. Las visitas registradas el día de hoy (paginadas).
     * 2. Los resultados de una búsqueda histórica por rango de fechas (paginados).
     */
    public function index(Request $request)
    {
        // 1. Consulta para las visitas de hoy
        $visitasHoy = RegistroVisita::with('user', 'procedencias')
            ->whereDate('hora_inicio', Carbon::today())
            ->orderBy('hora_inicio', 'desc')
            ->paginate(10, ['*'], 'visitasHoyPage'); // Paginador independiente

        
        // 2. Búsqueda histórica
        $resultadosBusqueda = null;
        $hasFilters = false;

        if ($request->has('buscar') && $request->filled('date_range')) {
            $hasFilters = true;
            $queryResultados = RegistroVisita::with('user', 'procedencias');

            $dates = explode(' a ', $request->date_range);
            $startDate = Carbon::parse(trim($dates[0]))->startOfDay();
            $endDate = isset($dates[1]) ? Carbon::parse(trim($dates[1]))->endOfDay() : $startDate->copy()->endOfDay();
            
            $queryResultados->whereBetween('hora_inicio', [$startDate, $endDate]);

            $resultadosBusqueda = $queryResultados->orderBy('hora_inicio', 'desc')
                                    ->paginate(10, ['*'], 'historialPage') 
                                    ->appends($request->query()); 
        
        } else {
            $resultadosBusqueda = new LengthAwarePaginator(collect(), 0, 10, 1, [
                'path' => $request->url(),
                'query' => $request->query()
            ]);
        }
        
        return view('admin.registros.index', compact('visitasHoy', 'resultadosBusqueda', 'hasFilters'));
    }

    /**
     * Muestra el formulario para crear un nuevo registro de visita.
     * Pasa la lista estática de estados de México y "Extranjero".
     */
    public function create()
    {
        $estados = [
            'Aguascalientes', 'Baja California', 'Baja California Sur', 'Campeche', 'Chiapas', 'Chihuahua', 'Ciudad de México', 'Coahuila', 'Colima', 'Durango', 'Estado de México', 'Guanajuato', 'Guerrero', 'Hidalgo', 'Jalisco', 'Michoacán', 'Morelos', 'Nayarit', 'Nuevo León', 'Oaxaca', 'Puebla', 'Querétaro', 'Quintana Roo', 'San Luis Potosí', 'Sinaloa', 'Sonora', 'Tabasco', 'Tamaulipas', 'Tlaxcala', 'Veracruz', 'Yucatán', 'Zacatecas', 'Extranjero'
        ];
        return view('admin.registros.create', compact('estados'));
    }

    /**
     * Almacena un nuevo registro de visita en la base de datos.
     */
    public function store(Request $request)
    {
        // 1. Validación básica de campos
        $request->validate([
            'total_visitantes' => 'required|integer|min:1',
            'menores_edad' => 'required|integer|min:0',
            'adultos' => 'required|integer|min:0',
            'hombres' => 'required|integer|min:0',
            'mujeres' => 'required|integer|min:0',
            'procedencia' => 'required|array|min:1',
            'procedencia.*' => 'required|string',
            'foto' => 'nullable|image|max:50000', // 50MB max
        ]);

        // 2. Validación personalizada: Asegurar que las sumas coincidan con el total de visitantes
        $total_visitantes = (int)$request->input('total_visitantes');
        $hombres = (int)$request->input('hombres');
        $mujeres = (int)$request->input('mujeres');
        $adultos = (int)$request->input('adultos');
        $menores_edad = (int)$request->input('menores_edad');

        $errors = [];
        if (($hombres + $mujeres) !== $total_visitantes) {
            $errors['hombres'] = 'La suma de hombres y mujeres (' . ($hombres + $mujeres) . ') debe ser igual al total (' . $total_visitantes . ').';
        }
        if (($adultos + $menores_edad) !== $total_visitantes) {
            $errors['adultos'] = 'La suma de adultos y menores (' . ($adultos + $menores_edad) . ') debe ser igual al total (' . $total_visitantes . ').';
        }

        if (!empty($errors)) {
            return back()->withErrors($errors)->withInput();
        }

        // 3. Preparar los datos para el modelo RegistroVisita
        $data = $request->only('total_visitantes', 'menores_edad', 'adultos', 'hombres', 'mujeres');
        $data['user_id'] = Auth::id();
        $data['hora_inicio'] = Carbon::now(); 

        if ($request->hasFile('foto')) {
            $data['foto_url'] = $request->file('foto')->store('visitas', 'public');
        }

        // 4. Crear el registro de visita principal
        $registroVisita = RegistroVisita::create($data);

        // 5. Guardar cada procedencia
        foreach ($request->procedencia as $lugar) {
            $registroVisita->procedencias()->create([
                'nombre_lugar' => $lugar
            ]);
        }

        return redirect()->route('admin.registros.index')->with('success', 'Visita registrada con éxito.');
    }

    /**
     * Finaliza una visita activa (establece hora_fin y status = 'finalizado').
     */
    public function finish(RegistroVisita $registro)
    {
        // Autorización: Utiliza 'RegistroVisitaPolicy' para verificar el permiso.
        // Esto llamará a 'before()' (para el Director) y luego a 'update()' (para el Personal).
        $this->authorize('update', $registro);

        // Asignar los valores para finalizar
        $registro->hora_fin = Carbon::now();
        $registro->status = 'finalizado';

        // Guardar con manejo de errores
        try {
            $result = $registro->save(); 

            if ($result === false) {
                Log::warning('El guardado de RegistroVisita ID ' . $registro->id . ' fue cancelado por un evento de modelo.');
                return back()->withErrors(['save_error' => 'No se pudo finalizar la visita (cancelado por evento).']);
            }

        } catch (\Exception $e) {
            Log::error('Error al finalizar visita ID ' . $registro->id . ': ' . $e->getMessage());
            return back()->withErrors(['save_error' => 'Error al finalizar la visita: ' . $e->getMessage()]);
        }

        return redirect()->route('admin.registros.index')->with('success', 'Recorrido finalizado con éxito.');
    }

    /**
     * Elimina un registro de visita.
     */
    public function destroy(RegistroVisita $registro)
    {
        // Autorización: Utiliza 'RegistroVisitaPolicy' para verificar el permiso.
        $this->authorize('delete', $registro);

        // 1. Eliminar la foto del almacenamiento si existe
        if ($registro->foto_url) {
            Storage::disk('public')->delete($registro->foto_url);
        }

        // 2. Eliminar el registro de la base de datos
        $registro->delete();

        return redirect()->route('admin.registros.index')->with('success', 'Registro de visita eliminado con éxito.');
    }
}