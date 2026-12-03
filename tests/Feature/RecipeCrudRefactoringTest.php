<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Jobs\SendRecipeCreatedNotificationJob;
use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class RecipeCrudRefactoringTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_recipe_with_ingredients_and_dispatch_job(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $category = Category::factory()->create();
        $ingredients = Ingredient::factory()->count(2)->create();

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/v1/recipes', [
            'title' => 'Тестовий рецепт',
            'category_id' => $category->id,
            'status' => 'published',
            'ingredients' => $ingredients->pluck('id')->toArray(),
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.title', 'Тестовий рецепт');

        $this->assertDatabaseHas('recipes', [
            'title' => 'Тестовий рецепт',
            'category_id' => $category->id,
            'user_id' => $user->id,
        ]);

        $recipe = Recipe::where('title', 'Тестовий рецепт')->firstOrFail();

        foreach ($ingredients as $ingredient) {
            $this->assertDatabaseHas('ingredient_recipe', [
                'recipe_id' => $recipe->id,
                'ingredient_id' => $ingredient->id,
            ]);
        }

        $this->assertDatabaseCount('ingredient_recipe', 2);

        Queue::assertPushed(SendRecipeCreatedNotificationJob::class, 1);
    }

    public function test_web_and_api_controllers_produce_identical_database_state(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $category = Category::factory()->create();
        $ingredients = Ingredient::factory()->count(2)->create();

        $data = [
            'category_id' => $category->id,
            'status' => 'published',
            'ingredients' => $ingredients->pluck('id')->toArray(),
        ];

        // Створення через Web
        $webResponse = $this->actingAs($user)
            ->withHeaders(['X-Author-Role' => 'author'])
            ->post('/recipes', array_merge($data, [
                'title' => 'Рецепт через Web',
            ]));

        $webResponse->assertRedirect(route('recipes.index'));

        // Створення через REST API
        Sanctum::actingAs($user);

        $apiResponse = $this->postJson('/api/v1/recipes', array_merge($data, [
            'title' => 'Рецепт через API',
        ]));

        $apiResponse->assertStatus(201);

        $webRecipe = Recipe::where('title', 'Рецепт через Web')->firstOrFail();
        $apiRecipe = Recipe::where('title', 'Рецепт через API')->firstOrFail();

        // Перевірка однаковості збережених даних
        $this->assertSame($webRecipe->category_id, $apiRecipe->category_id);
        $this->assertSame($webRecipe->user_id, $apiRecipe->user_id);
        $this->assertSame($webRecipe->status, $apiRecipe->status);

        $this->assertEquals(
            $webRecipe->ingredients()->orderBy('ingredients.id')->pluck('ingredients.id')->toArray(),
            $apiRecipe->ingredients()->orderBy('ingredients.id')->pluck('ingredients.id')->toArray()
        );

        $this->assertDatabaseCount('recipes', 2);

        Queue::assertPushed(SendRecipeCreatedNotificationJob::class, 2);
    }
}
