<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class RecipeApiSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_cannot_create_recipe(): void
    {
        $response = $this->postJson('/api/v1/recipes', [
            'title' => 'Test Recipe',
        ]);

        $response->assertStatus(401);
    }

    public function test_user_cannot_delete_another_users_recipe(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();

        $category = Category::create([
            'name' => 'Test Category',
            'slug' => 'test-category',
        ]);

        $recipe = Recipe::create([
            'user_id' => $owner->id,
            'category_id' => $category->id,
            'title' => 'Test Recipe',
            'status' => 'published',
        ]);

        Sanctum::actingAs($intruder);

        $response = $this->deleteJson("/api/v1/recipes/{$recipe->id}");

        $response->assertStatus(403);
    }

    public function test_guest_is_redirected_to_login_when_accessing_create_page(): void
    {
        $response = $this->get('/recipes/create');

        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_cannot_edit_another_users_recipe_via_web(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();

        $category = Category::create([
            'name' => 'Test Category',
            'slug' => 'test-category',
        ]);

        $recipe = Recipe::create([
            'user_id' => $owner->id,
            'category_id' => $category->id,
            'title' => 'Test Recipe',
            'status' => 'published',
        ]);

        $response = $this->actingAs($intruder)
            ->get("/recipes/{$recipe->id}/edit");

        $response->assertStatus(403);
    }
}
