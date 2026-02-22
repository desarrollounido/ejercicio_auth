<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RolController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;


Route::prefix('v1')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::apiResource('/usuarios', UserController::class);

    Route::middleware('auth.api')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::middleware('role:administrador')->group(function () {
            
        });

        Route::middleware('role:funcionario, administrador')->group(function () {
            Route::apiResource('/roles', RolController::class);
        });
    });
});