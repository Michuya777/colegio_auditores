<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdministradorController;
use App\Http\Controllers\AsistenteController;
use App\Http\Controllers\AfiliadoController;
use App\Http\Controllers\AporteController;

Route::get('/test-role', function () {
    return response()->json(['ok' => true]);
})->middleware(['auth:sanctum', 'role:superadmin']);



// Rutas públicas
Route::post('/login', [AuthController::class, 'login']);

// Rutas protegidas con Sanctum
Route::middleware('auth:sanctum')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout']);

    // Solo superadmin puede crear administradores
    Route::middleware('role:superadmin')->group(function () {
        Route::post('/admin/registrar', [AdministradorController::class, 'store']);
    });

    // Admin
    Route::middleware('role:admin')->group(function () {
        Route::apiResource('asistentes', AsistenteController::class);
    });

    // Asistente
    Route::middleware('role:asistente')->group(function () {
        Route::apiResource('afiliados', AfiliadoController::class);
        Route::apiResource('aportes', AporteController::class);
    });

    // Afiliado
    Route::middleware('role:afiliado')->group(function () {
        Route::get('/mi-perfil', [AfiliadoController::class, 'perfil']);
        Route::get('/mis-aportes', [AporteController::class, 'misAportes']);
    });

});
