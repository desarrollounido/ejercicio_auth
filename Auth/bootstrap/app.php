<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions as Exceptions;
use Illuminate\Foundation\Configuration\Middleware as Middleware;
use Illuminate\Foundation\Bootstrap\LoadEnvironmentVariables;

use App\Http\Middleware\AuthenticateApi;
use App\Http\Middleware\RolMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        api: __DIR__.'/../routes/api.php',
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'auth.api' => AuthenticateApi::class,
            'role' => RolMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
