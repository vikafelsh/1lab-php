<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecipeAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_without_author_role(): void
    {
        $response = $this->postJson('/recipes', [
            'title' => 'Борщ',
        ]);

        $response->assertStatus(403);
    }

    public function test_with_author_role(): void
    {
        $category = Category::factory()->create();
        $user = User::factory()->create();

        $response = $this->withHeaders([
            'X-Author-Role' => 'author',
        ])->postJson('/recipes', [
            'title' => 'Борщ',
            'category_id' => $category->id,
            'user_id' => $user->id,
            'status' => 'published',
        ]);

        $response->assertStatus(201);
        $response->assertHeader('X-Security-Policy', 'Enforced');
    }
}
