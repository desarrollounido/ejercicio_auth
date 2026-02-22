<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RolMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = $request->user('api'); // corregido

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'No autenticado, Inicia Sesión'
            ], 401);
        }

        $userRole = $user->roles->nombre_rol; // asumiendo que es un solo rol

        if (!in_array($userRole, $roles)) { // corregido
            return response()->json([
                'success' => false,
                'message' => 'No autorizado, no tienes permisos para acceder a este recurso'
            ], 403);
        }

        return $next($request);
    }
}