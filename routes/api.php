<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;

/*
| API Routes
| Public: register, login
| Protected: user CRUD and stats (middleware auth:sanctum)
*/

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    // CRUD usuarios
    Route::get('/users', [UserController::class, 'index']);
    Route::get('/users/{id}', [UserController::class, 'show']);
    Route::put('/users/{id}', [UserController::class, 'update']);
    Route::delete('/users/{id}', [UserController::class, 'destroy']);

    // Estadísticas
    Route::get('/users/stats/day', [UserController::class, 'statsByDay']);
    Route::get('/users/stats/week', [UserController::class, 'statsByWeek']);
    Route::get('/users/stats/month', [UserController::class, 'statsByMonth']);
});
