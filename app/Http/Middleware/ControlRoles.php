<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ControlRoles
{
    /**
     * Se usa en las rutas como 'rol:1' o 'rol:1,2' si la ruta la comparten varios roles.
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // 1. Si ni siquiera está logueado, lo mandamos al login
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // 2. Si está logueado pero su rol no está entre los permitidos para esa ruta
        $permitidos = array_map('intval', $roles);

        if (!in_array(auth()->user()->role_id, $permitidos, true)) {
            abort(403, 'No tenés permisos para ingresar a esa sección.');
        }

        return $next($request);
    }
}
