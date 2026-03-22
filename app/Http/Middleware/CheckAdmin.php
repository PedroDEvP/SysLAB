<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Only allow if user is logged in, has a profile, and cargo is 'administrador'
        if (auth()->check() && auth()->user()->perfil && auth()->user()->perfil->cargo === 'administrador') {
            return $next($request);
        }

        // If not admin, redirect back to dashboard with error
        return redirect('/dashboard')->with('error', 'Acceso denegado. Esta sección solo está disponible para administradores.');
    }
}
