<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\PerfilUsuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UsuarioController extends Controller
{
    /**
     * Display a listing of the users.
     */
    public function index()
    {
        $usuarios = User::with('perfil')->get();
        return view('usuarios.index', compact('usuarios'));
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'usuario'   => 'required|string|max:50|unique:usuarios,nombre_usuario',
            'password'  => 'required|string|min:6',
            'nombres'   => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'dni'       => 'required|string|size:8|unique:perfil_usuario,dni',
            'email'     => 'required|email|max:100|unique:perfil_usuario,email',
            'cargo'     => 'required|in:administrador,digitador',
            'estado'    => 'required|in:activo,inactivo'
        ]);

        $user = User::create([
            'nombre_usuario' => $request->usuario,
            'contrasena'     => Hash::make($request->password),
        ]);

        PerfilUsuario::create([
            'usuario_id' => $user->id_usuario,
            'nombres'    => $request->nombres,
            'apellidos'  => $request->apellidos,
            'dni'        => $request->dni,
            'email'      => $request->email,
            'cargo'      => $request->cargo,
            'estado'     => $request->estado,
        ]);

        return redirect()->route('usuarios')->with('success', 'Usuario creado correctamente.');
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $perfil = $user->perfil;

        $request->validate([
            'usuario'   => ['required', 'string', 'max:50', Rule::unique('usuarios', 'nombre_usuario')->ignore($user->id_usuario, 'id_usuario')],
            'nombres'   => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'dni'       => ['required', 'string', 'size:8', Rule::unique('perfil_usuario', 'dni')->ignore($perfil->id, 'id')],
            'email'     => ['required', 'email', 'max:100', Rule::unique('perfil_usuario', 'email')->ignore($perfil->id, 'id')],
            'cargo'     => 'required|in:administrador,digitador',
            'estado'    => 'required|in:activo,inactivo'
        ]);

        $user->nombre_usuario = $request->usuario;
        if ($request->filled('password')) {
            $user->contrasena = Hash::make($request->password);
        }
        $user->save();

        if ($perfil) {
            $perfil->update([
                'nombres'   => $request->nombres,
                'apellidos' => $request->apellidos,
                'dni'       => $request->dni,
                'email'     => $request->email,
                'cargo'     => $request->cargo,
                'estado'    => $request->estado,
            ]);
        }

        return redirect()->route('usuarios')->with('success', 'Usuario actualizado correctamente.');
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        // Prevent deleting oneself
        if ($user->id_usuario === auth()->id()) {
            return redirect()->route('usuarios')->with('error', 'No puedes eliminar tu propia cuenta.');
        }

        // It's safer to just set as inactive if there are foreign key constraints, 
        // but the instructions ask for a functional CRUD. 
        // Try deleting profile then user.
        if ($user->perfil) {
            $user->perfil->delete();
        }
        $user->delete();

        return redirect()->route('usuarios')->with('success', 'Usuario eliminado permanentemente.');
    }
}
