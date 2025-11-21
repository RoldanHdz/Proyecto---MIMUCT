<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sala;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class SalaController extends Controller
{
    /**
     * Muestra una lista paginada de todas las salas.
     */
    public function index()
    {
        $salas = Sala::paginate(10);
        return view('admin.salas.index', compact('salas'));
    }

    /**
     * Muestra el formulario para crear una new sala.
     */
    public function create()
    {
        return view('admin.salas.create');
    }

    /**
     * Almacena una nueva sala en la base de datos.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100|unique:salas',
            'descripcion' => 'nullable|string',
            'imagen' => 'nullable|image|max:50000', // 50MB max
            'video' => 'nullable|mimes:mp4,mov,ogg,qt|max:102400', // 100MB max
            'imagen_360_url' => 'nullable|url|max:500', // Campo de texto (URL)
        ]);

        // Guarda todos los datos excepto los archivos
        $data = $request->except(['imagen', 'video']);

        // Manejo de la imagen principal
        if ($request->hasFile('imagen')) {
            $data['imagen_url'] = $request->file('imagen')->store('salas/normal', 'public'); 
        }

        // Manejo del video
        if ($request->hasFile('video')) {
            $data['video_url'] = $request->file('video')->store('salas/videos', 'public'); 
        }

        Sala::create($data);

        return redirect()->route('admin.salas.index')->with('success', 'Sala creada con éxito.');
    }

    /**
     * Muestra una sala específica.
     * Redirige a la vista de edición.
     */
    public function show(Sala $sala)
    {
         return redirect()->route('admin.salas.edit', $sala);
    }

    /**
     * Muestra el formulario de edición para una sala específica.
     */
    public function edit(Sala $sala)
    {
        return view('admin.salas.edit', compact('sala'));
    }

    /**
     * Actualiza una sala específica en la base de datos.
     */
    public function update(Request $request, Sala $sala)
    {
        $request->validate([
            'nombre' => [
                'required','string','max:100',
                Rule::unique('salas')->ignore($sala->id),
            ],
            'descripcion' => 'nullable|string',
            'imagen' => 'nullable|image|max:50000', // 50MB max
            'video' => 'nullable|mimes:mp4,mov,ogg,qt|max:102400', // 100MB max
            'imagen_360_url' => 'nullable|url|max:500', 
        ]);

        $data = $request->except(['imagen', 'video']);

        // Manejo de la actualización de la imagen principal
        if ($request->hasFile('imagen')) {
            // 1. Borrar la imagen anterior si existe
            if ($sala->imagen_url) {
                Storage::disk('public')->delete($sala->imagen_url);
            }
            // 2. Almacenar la nueva imagen
            $data['imagen_url'] = $request->file('imagen')->store('salas/normal', 'public');
        }

        // Manejo de la actualización del video
        if ($request->hasFile('video')) {
            // 1. Borrar el video anterior si existe
            if ($sala->video_url) {
                Storage::disk('public')->delete($sala->video_url);
            }
            // 2. Almacenar el nuevo video
            $data['video_url'] = $request->file('video')->store('salas/videos', 'public');
        }
        
        $sala->update($data);

        return redirect()->route('admin.salas.index')->with('success', 'Sala actualizada con éxito.');
    }

    /**
     * Elimina una sala y sus archivos asociados del almacenamiento.
     */
    public function destroy(Sala $sala)
    {
        // Borrar la imagen principal si existe
        if ($sala->imagen_url) {
            Storage::disk('public')->delete($sala->imagen_url);
        }
        
        // Borrar el video si existe
        if ($sala->video_url) {
            Storage::disk('public')->delete($sala->video_url);
        }

        // Borrar el registro de la base de datos
        $sala->delete();
        
        return redirect()->route('admin.salas.index')->with('success', 'Sala eliminada con éxito.');
    }
}