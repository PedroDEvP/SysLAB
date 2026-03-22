<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\PerfilUsuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Show the registration form.
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Handle login attempt.
     */
    public function authenticate(Request $request)
    {
        $request->validate([
            'usuario'  => 'required|string',
            'password' => 'required|string',
            'cargo'    => 'required|in:administrador,digitador',
        ]);

        // Find the user by username
        $user = User::where('nombre_usuario', $request->usuario)->first();

        if ($user && Hash::check($request->password, $user->contrasena)) {
            // Check if the user's cargo matches what was selected
            $perfil = $user->perfil;

            if ($perfil && $perfil->estado === 'inactivo') {
                return back()->withErrors([
                    'usuario' => 'Tu cuenta está inactiva. Por favor, contacta con el administrador.',
                ])->withInput($request->except('password'));
            }

            if ($perfil && $perfil->cargo === $request->cargo) {
                Auth::login($user);
                $request->session()->regenerate();

                return redirect()->intended('/dashboard')
                    ->with('login_success', true)
                    ->with('userName', $perfil->nombres ?? $user->nombre_usuario);
            }

            return back()->withErrors([
                'cargo' => 'El cargo seleccionado no coincide con tu perfil registrado.',
            ])->withInput($request->except('password'));
        }

        return back()->withErrors([
            'usuario' => 'Las credenciales proporcionadas son incorrectas.',
        ])->withInput($request->except('password'));
    }

    /**
     * Handle registration.
     */
    public function store(Request $request)
    {
        $request->validate([
            'usuario'               => 'required|string|max:50|unique:usuarios,nombre_usuario',
            'password'              => 'required|string|min:6|confirmed',
            'nombres'               => 'required|string|max:100',
            'apellidos'             => 'required|string|max:100',
            'dni'                   => 'required|string|size:8|unique:perfil_usuario,dni',
            'email'                 => 'required|email|max:100|unique:perfil_usuario,email',
            'telefono'              => 'nullable|string|max:15',
            'cargo'                 => 'required|in:administrador,digitador',
        ], [
            'usuario.required'      => 'El nombre de usuario es obligatorio.',
            'usuario.unique'        => 'Este nombre de usuario ya está en uso.',
            'password.required'     => 'La contraseña es obligatoria.',
            'password.min'          => 'La contraseña debe tener al menos 6 caracteres.',
            'password.confirmed'    => 'Las contraseñas no coinciden.',
            'nombres.required'      => 'Los nombres son obligatorios.',
            'apellidos.required'    => 'Los apellidos son obligatorios.',
            'dni.required'          => 'El DNI es obligatorio.',
            'dni.size'              => 'El DNI debe tener exactamente 8 caracteres.',
            'dni.unique'            => 'Este DNI ya está registrado.',
            'email.required'        => 'El email es obligatorio.',
            'email.unique'          => 'Este email ya está registrado.',
            'cargo.required'        => 'Debe seleccionar un cargo.',
        ]);

        // Create the user in the `usuarios` table
        $user = User::create([
            'nombre_usuario' => $request->usuario,
            'contrasena'     => Hash::make($request->password),
        ]);

        // Create the profile in the `perfil_usuario` table
        PerfilUsuario::create([
            'usuario_id' => $user->id_usuario,
            'nombres'    => $request->nombres,
            'apellidos'  => $request->apellidos,
            'dni'        => $request->dni,
            'email'      => $request->email,
            'telefono'   => $request->telefono,
            'cargo'      => $request->cargo,
            'estado'     => 'activo',
        ]);

        // Log the user in automatically
        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/dashboard')->with('success', '¡Cuenta creada exitosamente! Bienvenido, ' . $request->nombres . '.');
    }

    /**
     * Log out the user.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
