<?php

declare(strict_types=1);

use App\Http\Controllers\RecipeController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('home'))->name('home');

Route::get('/health', fn () => response()->json([
    'status' => 'OK',
    'timestamp' => now(),
]));

Route::prefix('recipes')->name('recipes.')->group(function () {
    Route::get('/', [RecipeController::class, 'index'])->name('index');

    Route::get('/create', [RecipeController::class, 'create'])->name('create');

    Route::post('/', [RecipeController::class, 'store'])
        ->middleware('recipe.access')->name('store');

    Route::get('/{id}', [RecipeController::class, 'show'])
        ->whereNumber('id')->name('show');

    Route::put('/{id}', [RecipeController::class, 'update'])
        ->middleware('recipe.access')
        ->whereNumber('id')->name('update');

    Route::get('/{id}/edit', [RecipeController::class, 'edit'])
        ->whereNumber('id')->name('edit');

    Route::delete('/{id}', [RecipeController::class, 'destroy'])
        ->whereNumber('id')->name('destroy');
});
