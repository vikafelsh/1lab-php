
@extends('layouts.app')

@section('title', 'Список рецептів')

@section('content')
<h1>Список рецептів</h1>

@can('create', App\Models\Recipe::class)
    <a href="{{ route('recipes.create') }}" class="btn btn-primary mb-3">
        Додати рецепт
    </a>
@endcan

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Назва</th>
            <th>Категорія</th>
            <th>Інгредієнти</th>
            <th>Дії</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($recipes as $recipe)
            <tr>
                <td>{{ $recipe->id }}</td>
                <td>{{ $recipe->title }}</td>
                <td>{{ $recipe->category->name ?? 'Немає' }}</td>
                <td>
                    @foreach ($recipe->ingredients as $ingredient)
                        {{ $ingredient->name }}@unless($loop->last), @endunless
                    @endforeach
                </td>
                <td>
                    <a href="{{ route('recipes.show', $recipe->id) }}"
                       class="btn btn-sm btn-info">
                        Перегляд
                    </a>

                    @can('update', $recipe)
                        <a href="{{ route('recipes.edit', $recipe->id) }}"
                           class="btn btn-sm btn-warning">
                            Редагувати
                        </a>
                    @endcan

                    @can('delete', $recipe)
                        <form action="{{ route('recipes.destroy', $recipe->id) }}"
                              method="POST" class="d-inline"
                              onsubmit="return confirm('Дійсно видалити рецепт?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">
                                Видалити
                            </button>
                        </form>
                    @endcan
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5">Рецептів немає</td>
            </tr>
        @endforelse
    </tbody>
</table>

{{ $recipes->links('pagination::bootstrap-5') }}
@endsection
