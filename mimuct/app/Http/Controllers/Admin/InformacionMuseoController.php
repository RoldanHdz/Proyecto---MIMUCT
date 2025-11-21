<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\InformacionMuseo;

class InformacionMuseoController extends Controller
{
    /**
     * Muestra el formulario para editar la información del museo.
     * Busca la primera (y única) fila de información.
     * Si no existe, instancia un nuevo modelo para que el formulario no falle.
     */
    public function edit()
    {
        $informacion = InformacionMuseo::first() ?? new InformacionMuseo();
        return view('admin.informacion.edit', compact('informacion'));
    }

    /**
     * Actualiza (o crea) la información del museo en la base de datos.
     * Se utiliza updateOrCreate para manejar el registro único (id=1).
     */
    public function update(Request $request)
    {
        // Validación de los campos
        $request->validate([
            'mision' => 'required|string',
            'vision' => 'required|string',
            'direccion' => 'nullable|string|max:255',
            'telefono' => 'nullable|string|max:20',
            'horario' => 'nullable|string|max:100',
        ]);

        // Busca la fila con [id => 1] y la actualiza.
        InformacionMuseo::updateOrCreate(
            ['id' => 1], // El 'id' 1 es una suposición basada en el ::first(), así se asegura un "Singleton" en la tabla.
            $request->all() 
        );

        return redirect()->route('admin.informacion.edit')
                         ->with('success', '¡Información del museo actualizada con éxito!');
    }
}