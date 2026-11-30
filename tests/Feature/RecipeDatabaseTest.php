<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecipeDatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_fetch_recipes_with_relations(): void
    {
        $category = Category::factory()->create(['name' => 'Супи']);
        $user = User::factory()->create();

        Recipe::factory()->create([
            'category_id' => $category->id,
            'user_id' => $user->id,
            'title' => 'Борщ',
        ]);

        $response = $this->getJson('/recipes');

        $response->assertStatus(200)
            ->assertJsonFragment(['title' => 'Борщ'])
            ->assertJsonFragment(['name' => 'Супи']);
    }

    public function test_can_create_recipe_with_ingredients(): void
    {
        $category = Category::factory()->create();
        $user = User::factory()->create();
        $ingredients = Ingredient::factory()->count(2)->create();

        $response = $this->withHeaders([
            'X-Author-Role' => 'author',
        ])->postJson('/recipes', [
            'category_id' => $category->id,
            'user_id' => $user->id,
            'title' => 'Борщ',
            'status' => 'published',
            'ingredients' => $ingredients->pluck('id')->toArray(),
        ]);

        $response->assertStatus(201);

        $this->assertDatabaseHas('recipes', [
            'title' => 'Борщ',
            'category_id' => $category->id,
        ]);

        $recipeId = $response->json('data.id');

        foreach ($ingredients as $ingredient) {
            $this->assertDatabaseHas('ingredient_recipe', [
                'recipe_id' => $recipeId,
                'ingredient_id' => $ingredient->id,
            ]);
        }
    }
}
