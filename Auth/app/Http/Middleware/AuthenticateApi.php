<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateApi
{
    
    public function handle(Request $request, Closure $next, ...$guards): Response
    {
        if (!auth()->guard('api')->check()) {
            throw new AuthenticationException('No autenticado, Inicia Sesión'); 
        }

        return $next($request);
    }
}
