<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RecipeController extends Controller
{
    private array $items = [
        ['id' => 1, 'title' => 'Борщ', 'userId' => 1, 'categoryId' => 2, 'status' => 'published'],
        ['id' => 2, 'title' => 'Салат', 'userId' => 1, 'categoryId' => 3, 'status' => 'published'],
    ];

    public function index(): JsonResponse
    {
        return response()->json($this->items, 200);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'title' => 'required|string',
            'userId' => 'required|integer',
            'categoryId' => 'required|integer',
            'status' => 'required|string',
        ]);

        $recipe = ['id' => count($this->items) + 1] + $data;

        return response()->json($recipe, 201);
    }

    public function show(string $id): JsonResponse
    {
        foreach ($this->items as $item) {
            if ($item['id'] === (int) $id) {
                return response()->json($item, 200);
            }
        }

        return response()->json(['error' => 'Рецепт не знайдено'], 404);
    }
}
