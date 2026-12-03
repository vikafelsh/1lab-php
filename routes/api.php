<?php

declare(strict_types=1);

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\V1\CurrentUserController;
use App\Http\Controllers\Api\V1\RecipeApiController;
use App\Http\Controllers\HealthCheckController;
use Illuminate\Support\Facades\Route;

Route::get('/health', HealthCheckController::class)
    ->name('api.health');

Route::prefix('v1')->name('api.v1.')->group(function () {

    // Публічна авторизація
    Route::post('/register', [AuthController::class, 'register'])
        ->name('register');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login');

    // Публічний перегляд рецептів
    Route::apiResource('recipes', RecipeApiController::class)
        ->only(['index', 'show']);

    // Захищені маршрути
    Route::middleware('auth:sanctum')->group(function () {

        Route::get('/user', CurrentUserController::class)
            ->name('user');

        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('logout');

        Route::apiResource('recipes', RecipeApiController::class)
            ->except(['index', 'show']);
    });
});
