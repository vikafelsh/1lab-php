<?php

declare(strict_types=1);

namespace App\Services;

use App\Jobs\SendRecipeCreatedNotificationJob;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class RecipeService
{
    public function getPaginatedList(int $perPage = 10): LengthAwarePaginator
    {
        return Recipe::with(['category', 'ingredients'])
            ->latest()
            ->paginate($perPage);
    }

    public function createRecipe(array $data, User $author): Recipe
    {
        $recipe = DB::transaction(function () use ($data, $author): Recipe {
            $ingredients = $data['ingredients'] ?? [];
            unset($data['ingredients']);

            $data['user_id'] = $author->id;

            $recipe = Recipe::create($data);
            $recipe->ingredients()->sync($ingredients);

            return $recipe->load(['category', 'ingredients']);
        });

        SendRecipeCreatedNotificationJob::dispatch($recipe);

        return $recipe;
    }

    public function updateRecipe(Recipe $recipe, array $data): Recipe
    {
        return DB::transaction(function () use ($recipe, $data): Recipe {
            $ingredients = $data['ingredients'] ?? [];
            unset($data['ingredients'], $data['user_id']);

            $recipe->update($data);
            $recipe->ingredients()->sync($ingredients);

            return $recipe->load(['category', 'ingredients']);
        });
    }

    public function deleteRecipe(Recipe $recipe): void
    {
        DB::transaction(function () use ($recipe): void {
            $recipe->ingredients()->detach();
            $recipe->delete();
        });
    }

    public function calculateDiscountedPrice(
        float $price,
        float $discountPercent
    ): float {
        if ($price < 0 || $discountPercent < 0 || $discountPercent > 100) {
            throw new \InvalidArgumentException(
                'Некоректна ціна або відсоток знижки.'
            );
        }

        return round($price * (1 - $discountPercent / 100), 2);
    }
}
