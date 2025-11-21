<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Atraccion;
use App\Models\Sala;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AtraccionController extends Controller
{
    /**
     * Muestra una lista paginada de todas las atracciones.
     * Carga la relación 'sala'.
     */
    public function index()
    {
        //Carga 'sala' y pagina los resultados
        $atracciones = Atraccion::with('sala')->paginate(10);
        return view('admin.atracciones.index', compact('atracciones'));
    }

    /**
     * Muestra el formulario para crear una nueva atracción.
     * Pasa todas las salas disponibles a la vista.
     */
    public function create()
    {
        $salas = Sala::all();
        return view('admin.atracciones.create', compact('salas'));
    }

    /**
     * Almacena una nueva atracción en la base de datos.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100|unique:atracciones',
            'sala_id' => 'required|exists:salas,id',
            'descripcion' => 'nullable|string',
            'ubicacion' => 'nullable|string|max:255',
            'imagen' => 'nullable|image|max:50000', // 50MB max
        ]);

        $data = $request->except('imagen');

        // Manejo de la subida de imagen
        if ($request->hasFile('imagen')) {
            // Almacena en 'storage/app/public/atracciones'
            $data['imagen_url'] = $request->file('imagen')->store('atracciones', 'public');
        }

        Atraccion::create($data);

        return redirect()->route('admin.atracciones.index')->with('success', 'Atracción creada con éxito.');
    }

    /**
     * Muestra una atracción específica (actualmente sin uso).
     */
    public function show(Atraccion $atraccion)
    {
        // Método de recurso, actualmente no implementado
    }

    /**
     * Muestra el formulario de edición para una atracción específica.
     * Pasa la atracción y todas las salas a la vista.
     */
    public function edit(Atraccion $atraccion)
    {
        $salas = Sala::all();
        return view('admin.atracciones.edit', compact('atraccion', 'salas'));
    }

    /**
     * Actualiza una atracción específica en la base de datos.
     */
    public function update(Request $request, Atraccion $atraccion)
    {
        $request->validate([
            'nombre' => [
                'required', 'string', 'max:100',
                // Ignora el nombre de la atracción actual al validar unicidad
                Rule::unique('atracciones')->ignore($atraccion->id)
            ],
            'sala_id' => 'required|exists:salas,id',
            'descripcion' => 'nullable|string',
            'ubicacion' => 'nullable|string|max:255',
            'imagen' => 'nullable|image|max:50000', // 50MB max
        ]);

        $data = $request->except('imagen');

        // Manejo de la actualización de imagen
        if ($request->hasFile('imagen')) {
            // 1. Borrar la imagen anterior si existe
            if ($atraccion->imagen_url) {
                Storage::disk('public')->delete($atraccion->imagen_url);
            }
            // 2. Almacenar la nueva imagen
            $data['imagen_url'] = $request->file('imagen')->store('atracciones', 'public');
        }

        $atraccion->update($data);

        return redirect()->route('admin.atracciones.index')->with('success', 'Atracción actualizada con éxito.');
    }

    /**
     * Elimina una atracción de la base de datos.
     */
    public function destroy(Atraccion $atraccion)
    {
        // Borrar la imagen asociada del almacenamiento
        if ($atraccion->imagen_url) {
            Storage::disk('public')->delete($atraccion->imagen_url);
        }

        // Borrar el registro de la base de datos
        $atraccion->delete();
        
        return redirect()->route('admin.atracciones.index')->with('success', 'Atracción eliminada con éxito.');
    }
}