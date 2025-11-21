<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Define el middleware para este controlador.
     * Asegura que solo los usuarios con el rol 'Director' puedan acceder
     * a cualquier método de este controlador.
     */
    public static function middleware(): array
    {
        return [
            'auth',
            function ($request, $next) {
                // Comprueba el rol del usuario autenticado
                if (auth()->user()->rol !== 'Director') {
                    abort(403, 'Acción no autorizada. Solo el rol Director puede gestionar usuarios.');
                }
                return $next($request);
            },
        ];
    }
    
    /**
     * Muestra una lista paginada de todos los usuarios.
     */
    public function index()
    {
        $users = User::paginate(10);
        return view('admin.usuarios.index', compact('users'));
    }

    /**
     * Muestra el formulario para crear un nuevo usuario.
     */
    public function create()
    {
        return view('admin.usuarios.create');
    }

    /**
     * Almacena un nuevo usuario en la base de datos.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'rol' => ['required', Rule::in(['Director', 'Personal'])],
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            // Hashear la contraseña antes de guardarla
            'password' => Hash::make($request->password),
            'rol' => $request->rol,
        ]);

        return redirect()->route('admin.usuarios.index')->with('success', 'Usuario creado con éxito.');
    }

    /**
     * Muestra un usuario específico (actualmente sin uso).
     */
    public function show(User $user)
    {
        // Método de recurso, actualmente no implementado
    }

    /**
     * Muestra el formulario de edición para un usuario específico.
     */
    public function edit(User $usuario)
    {
         return view('admin.usuarios.edit', compact('usuario'));
    }

    /**
     * Actualiza un usuario específico en la base de datos.
     */
    public function update(Request $request, User $usuario)
    {
         $request->validate([
            'name' => [
                'required', 'string', 'max:255',
                Rule::unique('users')->ignore($usuario->id)
            ],
            'email' => [
                'required', 'string', 'email', 'max:255', 
                Rule::unique('users')->ignore($usuario->id)
            ],
            'password' => 'nullable|string|min:8|confirmed', // 'nullable' para no requerir cambio
            'rol' => ['required', Rule::in(['Director', 'Personal'])],
        ]);

        $data = $request->only('name', 'email', 'rol');

        // Solo actualizar la contraseña si se proporcionó una nueva
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $usuario->update($data);

        return redirect()->route('admin.usuarios.index')->with('success', 'Usuario actualizado con éxito.');
    }

    /**
     * Elimina un usuario de la base de datos.
     */
    public function destroy(User $usuario)
    {
        
        // Evitar que el 'Director' se pueda eliminar a sí mismo
        if ($usuario->id === auth()->id()) {
            return redirect()->route('admin.usuarios.index')->withErrors('No puedes eliminar tu propia cuenta.');
        }

        $usuario->delete();
        return redirect()->route('admin.usuarios.index')->with('success', 'Usuario eliminado con éxito.');
    }
}