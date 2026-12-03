<?php

declare(strict_types=1);

use App\Http\Controllers\RecipeController;
use App\Http\Controllers\WebAuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('home'))->name('home');

Route::get('/health', fn () => response()->json([
    'status' => 'OK',
    'timestamp' => now(),
]));

// Реєстрація та вхід для гостей
Route::middleware('guest')->group(function () {
    Route::get('/login', [WebAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [WebAuthController::class, 'login']);

    Route::get('/register', [WebAuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [WebAuthController::class, 'register']);
});

// Вихід для авторизованих користувачів
Route::post('/logout', [WebAuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Маршрути рецептів
Route::prefix('recipes')->name('recipes.')->group(function () {
    // Публічні маршрути
    Route::get('/', [RecipeController::class, 'index'])->name('index');
    Route::get('/{id}', [RecipeController::class, 'show'])
        ->whereNumber('id')->name('show');

    // Захищені маршрути
    Route::middleware('auth')->group(function () {
        Route::get('/create', [RecipeController::class, 'create'])->name('create');

        Route::post('/', [RecipeController::class, 'store'])
            ->middleware('recipe.access')->name('store');

        Route::get('/{id}/edit', [RecipeController::class, 'edit'])
            ->whereNumber('id')->name('edit');

        Route::put('/{id}', [RecipeController::class, 'update'])
            ->middleware('recipe.access')
            ->whereNumber('id')->name('update');

        Route::delete('/{id}', [RecipeController::class, 'destroy'])
            ->whereNumber('id')->name('destroy');
    });
});
