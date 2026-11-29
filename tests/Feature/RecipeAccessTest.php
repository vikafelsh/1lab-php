<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

class RecipeAccessTest extends TestCase
{
    public function test_without_author_role(): void
    {
        $response = $this->postJson('/recipes', [
            'title' => 'Борщ',
            'userId' => 1,
            'categoryId' => 2,
            'status' => 'published',
        ]);

        $response->assertStatus(403);
    }

    public function test_with_author_role(): void
    {
        $response = $this->withHeaders([
            'X-Author-Role' => 'author',
        ])->postJson('/recipes', [
            'title' => 'Борщ',
            'userId' => 1,
            'categoryId' => 2,
            'status' => 'published',
        ]);

        $response->assertStatus(201);
        $response->assertHeader('X-Security-Policy', 'Enforced');
    }
}
