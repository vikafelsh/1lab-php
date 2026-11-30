<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Recipe;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecipeViewTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_displays_recipes(): void
    {
        Recipe::factory()->create(['title' => 'Український борщ']);

        $response = $this->get('/recipes');

        $response->assertStatus(200)
            ->assertSee('Український борщ')
            ->assertSee('Додати рецепт');
    }

    public function test_create_form_validates_input(): void
    {
        $response = $this->post('/recipes', [
            'title' => '',
        ]);

        $response->assertSessionHasErrors(['title', 'category_id', 'user_id']);
    }
}
