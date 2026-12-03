<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Recipe\StoreRecipeRequest;
use App\Http\Requests\Recipe\UpdateRecipeRequest;
use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Recipe;
use App\Services\RecipeService;

class RecipeController extends Controller
{
    public function __construct(
        private readonly RecipeService $recipeService
    ) {}

    public function index()
    {
        $recipes = $this->recipeService->getPaginatedList();

        return view('recipes.index', compact('recipes'));
    }

    public function create()
    {
        $this->authorize('create', Recipe::class);

        $categories = Category::all();
        $ingredients = Ingredient::all();

        return view('recipes.create', compact('categories', 'ingredients'));
    }

    public function edit(Recipe $recipe)
    {
        $this->authorize('update', $recipe);

        $recipe->load('ingredients');

        $categories = Category::all();
        $ingredients = Ingredient::all();

        return view('recipes.edit', compact('recipe', 'categories', 'ingredients'));
    }

    public function store(StoreRecipeRequest $request)
    {
        $this->authorize('create', Recipe::class);

        $recipe = $this->recipeService->createRecipe(
            $request->validated(),
            $request->user()
        );

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'created',
                'data' => $recipe,
            ], 201);
        }

        return redirect()->route('recipes.index')
            ->with('success', 'Рецепт успішно створено!');
    }

    public function show(Recipe $recipe)
    {
        $recipe->load(['category', 'ingredients']);

        return view('recipes.show', compact('recipe'));
    }

    public function update(UpdateRecipeRequest $request, Recipe $recipe)
    {
        $this->authorize('update', $recipe);

        $recipe = $this->recipeService->updateRecipe(
            $recipe,
            $request->validated()
        );

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'data' => $recipe,
            ]);
        }

        return redirect()->route('recipes.index')
            ->with('success', 'Рецепт успішно оновлено!');
    }

    public function destroy(Recipe $recipe)
    {
        $this->authorize('delete', $recipe);

        $this->recipeService->deleteRecipe($recipe);

        return redirect()->route('recipes.index')
            ->with('success', 'Рецепт успішно видалено!');
    }
}
