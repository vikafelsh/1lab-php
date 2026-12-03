<?php

declare(strict_types=1);

use App\Http\Controllers\HealthCheckController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Web\RecipeController;
use App\Http\Controllers\WebAuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/health', HealthCheckController::class)->name('health');

// Реєстрація та вхід
Route::middleware('guest')->group(function () {
    Route::get('/login', [WebAuthController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [WebAuthController::class, 'login']);

    Route::get('/register', [WebAuthController::class, 'showRegisterForm'])
        ->name('register');

    Route::post('/register', [WebAuthController::class, 'register']);
});

// Вихід
Route::post('/logout', [WebAuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Захищені маршрути для створення, редагування та видалення
Route::resource('recipes', RecipeController::class)
    ->only(['create', 'edit', 'destroy'])
    ->middleware('auth');

// Створення та оновлення з перевіркою доступу
Route::resource('recipes', RecipeController::class)
    ->only(['store', 'update'])
    ->middleware(['auth', 'recipe.access']);

// Публічний перегляд рецептів
Route::resource('recipes', RecipeController::class)
    ->only(['index', 'show']);
