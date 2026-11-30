@extends('layouts.app')

@section('title', 'Список рецептів')

@section('content')
<h1>Список рецептів</h1>

<a href="{{ route('recipes.create') }}" class="btn btn-primary mb-3">
    Додати рецепт
</a>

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
                        {{ $ingredient->name }}
                    @endforeach
                </td>
                <td>
                    <a href="{{ route('recipes.show', $recipe->id) }}" class="btn btn-info btn-sm">
                        Перегляд
                    </a>
                    <a href="{{ route('recipes.edit', $recipe->id) }}" class="btn btn-warning btn-sm">
                        Редагувати
                    </a>
                    <form action="{{ route('recipes.destroy', $recipe->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Видалити</button>
                    </form>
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
