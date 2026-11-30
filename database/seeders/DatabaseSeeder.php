<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Recipe;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $ingredients = Ingredient::factory()->count(6)->create();

        Category::factory()
            ->count(3)
            ->has(
                Recipe::factory()
                    ->count(4)
                    ->hasAttached(
                        $ingredients->random(2),
                        ['quantity' => 100]
                    )
            )
            ->create();
    }
}
