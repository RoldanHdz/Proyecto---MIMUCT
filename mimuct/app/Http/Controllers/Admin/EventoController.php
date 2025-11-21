<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Evento;
use App\Models\EventoImagen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class EventoController extends Controller
{
    /**
     * Muestra la lista de eventos, separada en dos listas paginadas:
     * 'eventosPendientes' y 'eventosRealizados'.
     */
    public function index()
    {
        // Consulta paginada para eventos pendientes
        $eventosPendientes = Evento::where('estado', 'pendiente')
                            ->orderBy('fecha_evento', 'desc')
                            ->paginate(10, ['*'], 'pendientes_page'); // 'pendientes_page' para paginación independiente

        // Consulta paginada para eventos realizados (con galería)
        $eventosRealizados = Evento::where('estado', 'realizado')
                            ->with('imagenes') // Carga eficiente de la galería
                            ->orderBy('fecha_evento', 'desc')
                            ->paginate(10, ['*'], 'realizados_page'); // 'realizados_page' para paginación independiente

        return view('admin.eventos.index', compact('eventosPendientes', 'eventosRealizados'));
    }

    /**
     * Alterna el estado de visibilidad (is_visible) de un evento vía AJAX.
     */
    public function toggleVisibility(Request $request, Evento $evento)
    {
        $request->validate(['visible' => 'required|boolean']);

        try {
            $evento->update(['is_visible' => $request->visible]);
            return response()->json(['success' => true, 'message' => 'Visibilidad actualizada.']);
        } catch (\Exception $e) {
            Log::error('Error al actualizar visibilidad del evento ' . $evento->id . ': ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error al actualizar.'], 500);
        }
    }

    /**
     * Muestra el formulario para crear un nuevo evento.
     */
    public function create()
    {
        return view('admin.eventos.create');
    }

    /**
     * Almacena un nuevo evento en la base de datos.
     */
    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'fecha_evento' => 'required|date',
            'estado' => 'required|in:pendiente,realizado',
            // El flyer es requerido solo si el estado es 'pendiente'
            'flyer' => 'nullable|image|max:50000|required_if:estado,pendiente',
        ]);

        $data = $request->only('titulo', 'descripcion', 'fecha_evento', 'estado', 'is_visible');

        // Manejo del flyer (solo para 'pendiente')
        if ($request->hasFile('flyer') && $request->estado == 'pendiente') {
            $data['flyer_url'] = $request->file('flyer')->store('eventos/flyers', 'public');
        }

        Evento::create($data);

        return redirect()->route('admin.eventos.index')->with('success', 'Evento creado con éxito.');
    }

    /**
     * Muestra la vista de edición.
     */
    public function show(Evento $evento)
    {
        // Redirige a la vista de edición
        return redirect()->route('admin.eventos.edit', $evento);
    }

    /**
     * Muestra el formulario de edición para un evento específico.
     */
    public function edit(Evento $evento)
    {
        // Carga la galería de imágenes solo si el evento está 'realizado'
        if ($evento->estado == 'realizado') {
            $evento->load('imagenes');
        }
        return view('admin.eventos.edit', compact('evento'));
    }

    /**
     * Actualiza un evento específico en la base de datos.
     * Maneja la lógica de cambio de estado (pendiente <-> realizado).
     */
    public function update(Request $request, Evento $evento)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'fecha_evento' => 'required|date',
            'estado' => 'required|in:pendiente,realizado',
            'flyer' => 'nullable|image|max:50000', // 50MB
            'imagenes_realizado.*' => 'nullable|image|max:50000' // 50MB por imagen
        ]);

        $data = $request->only('titulo', 'descripcion', 'fecha_evento', 'estado', 'is_visible');
        $nuevoEstado = $request->estado;
        $estadoAnterior = $evento->estado;

        // --- Lógica de Manejo de Archivos ---

        if ($nuevoEstado == 'pendiente') {
            // 1. Manejar el Flyer
            if ($request->hasFile('flyer')) {
                // Borrar flyer anterior si existe
                if ($evento->flyer_url) {
                    Storage::disk('public')->delete($evento->flyer_url);
                }
                $data['flyer_url'] = $request->file('flyer')->store('eventos/flyers', 'public');
            }
            
            // 2. Limpieza (si se cambió de 'realizado' a 'pendiente')
            if ($estadoAnterior == 'realizado') {
                $this->borrarGaleriaCompleta($evento);
            }

        } elseif ($nuevoEstado == 'realizado') {
            
            // 1. Manejar Galería
            if ($request->hasFile('imagenes_realizado')) {
                foreach ($request->file('imagenes_realizado') as $imagen) {
                    if ($imagen->isValid()) {
                        $path = $imagen->store('eventos/galeria', 'public');
                        $evento->imagenes()->create(['imagen_url' => $path]);
                    }
                }
            }

            // 2. Limpieza (si se cambió de 'pendiente' a 'realizado')
            if ($estadoAnterior == 'pendiente' && $evento->flyer_url) {
                Storage::disk('public')->delete($evento->flyer_url);
                $data['flyer_url'] = null; // Limpiar la URL en la BD
            }
        }

        $evento->update($data);

        return redirect()->route('admin.eventos.index')->with('success', 'Evento actualizado con éxito.');
    }

    /**
     * Elimina un evento y todos sus archivos asociados.
     */
    public function destroy(Evento $evento)
    {
        if ($evento->estado == 'pendiente' && $evento->flyer_url) {
            // Borrar el flyer
            Storage::disk('public')->delete($evento->flyer_url);
        } 
        
        if ($evento->estado == 'realizado') {
            // Borrar toda la galería (archivos y registros)
            $this->borrarGaleriaCompleta($evento);
        }

        // Borrar el registro del evento con todas sus relaciones
        $evento->delete(); 

        return redirect()->route('admin.eventos.index')->with('success', 'Evento eliminado con éxito.');
    }

    /**
     * (Helper) Borra todos los archivos y registros de la galería de un evento.
     */
    private function borrarGaleriaCompleta(Evento $evento)
    {
        // Carga las imágenes (solo la URL) si no están cargadas
        $evento->loadMissing('imagenes:id,evento_id,imagen_url');

        foreach ($evento->imagenes as $imagen) {
            // Borra el archivo del disco
            Storage::disk('public')->delete($imagen->imagen_url);
            // Borra el registro de la BD
            $imagen->delete(); 
        }
    }

}