<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\Recipe;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class SendRecipeCreatedNotificationJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Recipe $recipe
    ) {}

    public function handle(): void
    {
        Log::info('Створено новий рецепт', [
            'recipe_id' => $this->recipe->id,
            'title' => $this->recipe->title,
        ]);
    }
}
