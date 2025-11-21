<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use Illuminate\Support\Facades\Route;

// --- Rutas para visitantes (NO logueados) ---
Route::middleware('guest')->group(function () {
    
    // Muestra el formulario de inicio de sesión
    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    // Procesa el inicio de sesión
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
});

// --- Rutas para usuarios (SÍ logueados) ---
Route::middleware('auth')->group(function () {

    // Procesa el cierre de sesión
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});