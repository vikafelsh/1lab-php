<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\RecipeResource;
use App\Models\Recipe;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class RecipeApiController extends Controller
{
    #[OA\Get(
        path: '/recipes',
        summary: 'Отримати список рецептів із пагінацією',
        tags: ['Recipes'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Успішне отримання списку рецептів'
            ),
        ]
    )]
    public function index()
    {
        $recipes = Recipe::with(['category', 'ingredients'])
            ->orderBy('id', 'desc')
            ->paginate(10);

        return RecipeResource::collection($recipes);
    }

    #[OA\Get(
        path: '/recipes/{recipe}',
        summary: 'Отримати рецепт за ID',
        tags: ['Recipes'],
        parameters: [
            new OA\Parameter(
                name: 'recipe',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            ),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Рецепт знайдено'),
            new OA\Response(response: 404, description: 'Рецепт не знайдено'),
        ]
    )]
    public function show(Recipe $recipe)
    {
        return new RecipeResource(
            $recipe->load(['category', 'ingredients'])
        );
    }

    #[OA\Post(
        path: '/recipes',
        summary: 'Створити новий рецепт',
        security: [['bearerAuth' => []]],
        tags: ['Recipes'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['title', 'category_id', 'status'],
                properties: [
                    new OA\Property(
                        property: 'title',
                        type: 'string',
                        example: 'Український борщ'
                    ),
                    new OA\Property(
                        property: 'category_id',
                        type: 'integer',
                        example: 1
                    ),
                    new OA\Property(
                        property: 'description',
                        type: 'string',
                        example: 'Традиційна українська страва'
                    ),
                    new OA\Property(
                        property: 'status',
                        type: 'string',
                        example: 'published'
                    ),
                    new OA\Property(
                        property: 'ingredients',
                        type: 'array',
                        items: new OA\Items(type: 'integer'),
                        example: [1, 2]
                    ),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Рецепт успішно створено'
            ),
            new OA\Response(
                response: 401,
                description: 'Користувач не авторизований'
            ),
            new OA\Response(
                response: 403,
                description: 'Доступ заборонено'
            ),
            new OA\Response(
                response: 422,
                description: 'Помилка валідації'
            ),
        ]
    )]
    public function store(Request $request)
    {
        $this->authorize('create', Recipe::class);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'status' => 'required|string',
            'ingredients' => 'nullable|array',
            'ingredients.*' => 'exists:ingredients,id',
        ]);

        $ingredients = $data['ingredients'] ?? [];
        unset($data['ingredients']);

        $data['user_id'] = $request->user()->id;

        $recipe = Recipe::create($data);
        $recipe->ingredients()->sync($ingredients);

        return (new RecipeResource(
            $recipe->load(['category', 'ingredients'])
        ))->response()->setStatusCode(201);
    }

    #[OA\Put(
        path: '/recipes/{recipe}',
        summary: 'Оновити власний рецепт',
        security: [['bearerAuth' => []]],
        tags: ['Recipes'],
        parameters: [
            new OA\Parameter(
                name: 'recipe',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            ),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['title', 'category_id', 'status'],
                properties: [
                    new OA\Property(property: 'title', type: 'string', example: 'Оновлений борщ'),
                    new OA\Property(property: 'category_id', type: 'integer', example: 1),
                    new OA\Property(property: 'description', type: 'string', example: 'Оновлений опис рецепта'),
                    new OA\Property(property: 'status', type: 'string', example: 'published'),
                    new OA\Property(
                        property: 'ingredients',
                        type: 'array',
                        items: new OA\Items(type: 'integer'),
                        example: [1, 2]
                    ),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Рецепт успішно оновлено'),
            new OA\Response(response: 401, description: 'Користувач не авторизований'),
            new OA\Response(response: 403, description: 'Заборонено редагувати чужий рецепт'),
            new OA\Response(response: 404, description: 'Рецепт не знайдено'),
            new OA\Response(response: 422, description: 'Помилка валідації'),
        ]
    )]
    public function update(Request $request, Recipe $recipe)
    {
        $this->authorize('update', $recipe);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'status' => 'required|string',
            'ingredients' => 'nullable|array',
            'ingredients.*' => 'exists:ingredients,id',
        ]);

        $ingredients = $data['ingredients'] ?? [];
        unset($data['ingredients']);

        $recipe->update($data);
        $recipe->ingredients()->sync($ingredients);

        return new RecipeResource(
            $recipe->load(['category', 'ingredients'])
        );
    }

    #[OA\Delete(
        path: '/recipes/{recipe}',
        summary: 'Видалити власний рецепт',
        security: [['bearerAuth' => []]],
        tags: ['Recipes'],
        parameters: [
            new OA\Parameter(
                name: 'recipe',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            ),
        ],
        responses: [
            new OA\Response(response: 204, description: 'Рецепт успішно видалено'),
            new OA\Response(response: 401, description: 'Користувач не авторизований'),
            new OA\Response(response: 403, description: 'Заборонено видаляти чужий рецепт'),
            new OA\Response(response: 404, description: 'Рецепт не знайдено'),
        ]
    )]
    public function destroy(Recipe $recipe)
    {
        $this->authorize('delete', $recipe);

        $recipe->delete();

        return response()->noContent();
    }
}
