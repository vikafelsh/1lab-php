<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Recipe;
use Illuminate\Http\Request;

class RecipeController extends Controller
{
    public function index()
    {
        $recipes = Recipe::with(['category', 'ingredients'])
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('recipes.index', compact('recipes'));
    }

    public function create()
    {
        $this->authorize('create', Recipe::class);

        $categories = Category::all();
        $ingredients = Ingredient::all();

        return view('recipes.create', compact('categories', 'ingredients'));
    }

    public function edit(string $id)
    {
        $recipe = Recipe::with('ingredients')->findOrFail((int) $id);

        $this->authorize('update', $recipe);

        $categories = Category::all();
        $ingredients = Ingredient::all();

        return view('recipes.edit', compact('recipe', 'categories', 'ingredients'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', Recipe::class);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'status' => 'required|string',
            'ingredients' => 'nullable|array',
            'ingredients.*' => 'exists:ingredients,id',
        ]);

        $ingredients = $data['ingredients'] ?? [];
        unset($data['ingredients']);

        $data['user_id'] = auth()->id();

        $recipe = Recipe::create($data);
        $recipe->ingredients()->sync($ingredients);

        if ($request->expectsJson()) {
            $recipe->load(['category', 'ingredients']);

            return response()->json([
                'status' => 'created',
                'data' => $recipe,
            ], 201);
        }

        return redirect()->route('recipes.index')
            ->with('success', 'Рецепт успішно створено!');
    }

    public function show(string $id)
    {
        $recipe = Recipe::with(['category', 'ingredients'])
            ->findOrFail((int) $id);

        return view('recipes.show', compact('recipe'));
    }

    public function update(Request $request, string $id)
    {
        $recipe = Recipe::findOrFail((int) $id);

        $this->authorize('update', $recipe);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'status' => 'required|string',
            'ingredients' => 'nullable|array',
            'ingredients.*' => 'integer|exists:ingredients,id',
        ]);

        $ingredients = $data['ingredients'] ?? [];
        unset($data['ingredients']);

        $recipe->update($data);
        $recipe->ingredients()->sync($ingredients);

        if ($request->expectsJson()) {
            $recipe->load(['category', 'ingredients']);

            return response()->json([
                'status' => 'success',
                'data' => $recipe,
            ]);
        }

        return redirect()->route('recipes.index')
            ->with('success', 'Рецепт успішно оновлено!');
    }

    public function destroy(string $id)
    {
        $recipe = Recipe::findOrFail((int) $id);

        $this->authorize('delete', $recipe);

        $recipe->delete();

        return redirect()->route('recipes.index')
            ->with('success', 'Рецепт успішно видалено!');
    }
}
