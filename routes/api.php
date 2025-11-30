<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Api\PedidoController;
use Illuminate\Support\Facades\Route;

// RUTAS PÚBLICAS
// Consulta pública de pedidos (accesible sin autenticación)
Route::get('/consulta/{numero}/{cliente}', [PedidoController::class, 'consultaPublica']);
Route::get('/consulta', [PedidoController::class, 'consultaPorQuery']); // Versión con query parameters

// Autenticación para invitados
Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);
    
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
});

// RUTAS PROTEGIDAS (requieren autenticación)
Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});