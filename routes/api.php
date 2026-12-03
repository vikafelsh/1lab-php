<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\RecipeApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    // Публічні маршрути
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/recipes', [RecipeApiController::class, 'index']);
    Route::get('/recipes/{recipe}', [RecipeApiController::class, 'show']);

    // Захищені маршрути
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/user', fn (Request $request) => $request->user());

        Route::post('/logout', [AuthController::class, 'logout']);

        Route::post('/recipes', [RecipeApiController::class, 'store']);
        Route::put('/recipes/{recipe}', [RecipeApiController::class, 'update']);
        Route::delete('/recipes/{recipe}', [RecipeApiController::class, 'destroy']);
    });
});
