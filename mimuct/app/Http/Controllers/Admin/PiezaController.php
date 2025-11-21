<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pieza;
use App\Models\Sala;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Log;

class PiezaController extends Controller
{
    /**
     * Muestra una lista paginada de todas las piezas.
     * Carga la relación 'sala' para cada pieza.
     */
    public function index()
    {
        //Carga 'sala' y pagina los resultados
        $piezas = Pieza::with('sala')->paginate(10);
        return view('admin.piezas.index', compact('piezas'));
    }

    /**
     * Muestra el formulario para crear una nueva pieza.
     * Pasa todas las salas disponibles a la vista.
     */
    public function create()
    {
        $salas = Sala::all();
        return view('admin.piezas.create', compact('salas'));
    }

    /**
     * Almacena una nueva pieza en la base de datos.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100|unique:piezas',
            // Asegura que el N° de inventario sea único, si se proporciona
            'numero_inventario' => 'nullable|string|max:50|unique:piezas,numero_inventario',
            'sala_id' => 'required|exists:salas,id',
            'descripcion' => 'nullable|string',
            'imagen' => 'nullable|image|max:50000', // 50MB max
            'video_url' => 'nullable|url'
        ]);

        $data = $request->except('imagen');

        // Manejo de la subida de imagen
        if ($request->hasFile('imagen')) {
            $data['imagen_url'] = $request->file('imagen')->store('piezas', 'public');
        }

        Pieza::create($data);

        return redirect()->route('admin.piezas.index')->with('success', 'Pieza creada con éxito.');
    }

    /**
     * Muestra una pieza específica (actualmente sin uso).
     */
    public function show(Pieza $pieza)
    {
        // Método de recurso, actualmente no implementado
    }

    /**
     * Muestra el formulario de edición para una pieza específica.
     */
    public function edit(Pieza $pieza)
    {
        $salas = Sala::all();
        return view('admin.piezas.edit', compact('pieza', 'salas'));
    }

    /**
     * Actualiza una pieza específica en la base de datos.
     */
    public function update(Request $request, Pieza $pieza)
    {
        $request->validate([
            'nombre' => [
                'required', 'string', 'max:100', 
                Rule::unique('piezas')->ignore($pieza->id)
            ],
            'numero_inventario' => [
                'nullable','string','max:50',
                Rule::unique('piezas', 'numero_inventario')->ignore($pieza->id), 
            ],
            'sala_id' => 'required|exists:salas,id',
            'descripcion' => 'nullable|string',
            'imagen' => 'nullable|image|max:50000', // 50MB max
            'video_url' => 'nullable|url'
        ]);

        $data = $request->except('imagen');

        // Manejo de la actualización de imagen
        if ($request->hasFile('imagen')) {
            // 1. Borrar la imagen anterior si existe
            if ($pieza->imagen_url) {
                Storage::disk('public')->delete($pieza->imagen_url);
            }
            // 2. Almacenar la nueva imagen
            $data['imagen_url'] = $request->file('imagen')->store('piezas', 'public');
        }

        $pieza->update($data);

        return redirect()->route('admin.piezas.index')->with('success', 'Pieza actualizada con éxito.');
    }

    /**
     * Alterna el estado de visibilidad (is_visible) de una pieza vía AJAX.
     * Esto para permitir activar/desactivar la visibilidad de la pieza en las vistas públicas sin recargar la página. 
     */
    public function toggleVisibility(Request $request, Pieza $pieza)
    {
        $request->validate([
            'visible' => 'required|boolean',
        ]);

        try {
            $pieza->is_visible = $request->visible;
            $pieza->save();

            return response()->json(['success' => true, 'new_status' => $pieza->is_visible]);

        } catch (\Exception $e) {
            Log::error('Error al actualizar visibilidad de la pieza ' . $pieza->id . ': ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error al actualizar.'], 500);
        }
    }

    /**
     * Elimina una pieza de la base de datos.
     */
    public function destroy(Pieza $pieza)
    {
        // Borrar la imagen asociada del almacenamiento
        if ($pieza->imagen_url) {
            Storage::disk('public')->delete($pieza->imagen_url);
        }
        
        // Borrar el registro de la base de datos
        $pieza->delete();

        return redirect()->route('admin.piezas.index')->with('success', 'Pieza eliminada con éxito.');
    }

    /**
     * Genera un código QR (SVG) para la URL pública de la pieza.
     * La URL apunta a la vista pública usando el 'numero_inventario'.
     */
    public function generarQr(Pieza $pieza)
    {
        // Asegura que la ruta pública exista y esté nombrada como 'public.pieza.show'
        $url = route('public.pieza.show', ['numero_inventario' => $pieza->numero_inventario]);
    
        $qrCode = QrCode::format('svg')->size(300)->generate($url);

        return response($qrCode)->header('Content-Type', 'image/svg+xml');
    }
}