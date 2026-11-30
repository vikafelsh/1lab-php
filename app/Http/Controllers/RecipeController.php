<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RecipeController extends Controller
{
    public function index(): JsonResponse
    {
        $recipes = Recipe::with(['category', 'ingredients'])->paginate(15);

        return response()->json([
            'status' => 'success',
            'data' => $recipes,
        ], 200);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'user_id' => 'required|exists:users,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|string',
            'ingredients' => 'nullable|array',
            'ingredients.*' => 'integer|exists:ingredients,id',
        ]);

        $ingredients = $data['ingredients'] ?? [];
        unset($data['ingredients']);

        $recipe = Recipe::create($data);
        $recipe->ingredients()->sync($ingredients);
        $recipe->load(['category', 'ingredients']);

        return response()->json([
            'status' => 'created',
            'data' => $recipe,
        ], 201);
    }

    public function show(string $id): JsonResponse
    {
        $recipe = Recipe::with(['category', 'ingredients'])
            ->findOrFail((int) $id);

        return response()->json([
            'status' => 'success',
            'data' => $recipe,
        ], 200);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $recipe = Recipe::findOrFail((int) $id);

        $data = $request->validate([
            'category_id' => 'sometimes|exists:categories,id',
            'user_id' => 'sometimes|exists:users,id',
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'status' => 'sometimes|string',
            'ingredients' => 'sometimes|array',
            'ingredients.*' => 'integer|exists:ingredients,id',
        ]);

        if (array_key_exists('ingredients', $data)) {
            $recipe->ingredients()->sync($data['ingredients']);
            unset($data['ingredients']);
        }

        $recipe->update($data);
        $recipe->load(['category', 'ingredients']);

        return response()->json([
            'status' => 'success',
            'data' => $recipe,
        ], 200);
    }
}
