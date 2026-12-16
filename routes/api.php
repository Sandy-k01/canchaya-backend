<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CanchaController;
use App\Http\Controllers\Api\ClienteController;
use App\Http\Controllers\Api\DisponibilidadController;
use App\Http\Controllers\Api\ReporteController;
use App\Http\Controllers\Api\ReservaController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
// RN-03: máximo 5 intentos por minuto
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Canchas y horarios (lectura para todos; escritura solo administrador)
    Route::get('/canchas', [CanchaController::class, 'index']);
    Route::get('/canchas/{cancha}', [CanchaController::class, 'show']);
    Route::post('/canchas', [CanchaController::class, 'store']);
    Route::put('/canchas/{cancha}', [CanchaController::class, 'update']);
    Route::put('/canchas/{cancha}/horarios', [CanchaController::class, 'horarios']);

    // Clientes (el administrador reserva a su nombre)
    Route::get('/clientes', [ClienteController::class, 'index']);

    // Disponibilidad y reservas
    Route::get('/disponibilidad', [DisponibilidadController::class, 'index']);
    Route::get('/reservas', [ReservaController::class, 'index']);
    Route::post('/reservas', [ReservaController::class, 'store']);
    Route::post('/reservas/{reserva}/cancelar', [ReservaController::class, 'cancelar']);

    // Reportes (solo administrador)
    Route::get('/reportes/ocupacion', [ReporteController::class, 'ocupacion']);
});
