<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CanchaController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
// BR-011: máximo 5 intentos por minuto
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/canchas', [CanchaController::class, 'index']);
});
