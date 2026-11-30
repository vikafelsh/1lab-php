@extends('layouts.app')

@section('title', 'Редагувати рецепт')

@section('content')
<h1>Редагування рецепта #{{ $recipe->id }}</h1>

@if ($errors->any())
    <div class="alert alert-danger">Виправте помилки у формі.</div>
@endif

<form action="{{ route('recipes.update', $recipe->id) }}" method="POST">
    @csrf
    @method('PUT')

    <x-form.input name="title" label="Назва рецепта" :value="$recipe->title" required />
    <x-form.input name="description" label="Опис" :value="$recipe->description" />

    <div class="mb-3">
        <label class="form-label">Категорія</label>
        <select name="category_id" class="form-select" required>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    @selected(old('category_id', $recipe->category_id) == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Автор</label>
        <select name="user_id" class="form-select">
            @foreach ($users as $user)
                <option value="{{ $user->id }}"
                    @selected(old('user_id', $recipe->user_id) == $user->id)>
                    {{ $user->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Інгредієнти</label>
        @foreach ($ingredients as $ingredient)
            <div class="form-check">
                <input type="checkbox" name="ingredients[]"
                    class="form-check-input" value="{{ $ingredient->id }}"
                    @checked(in_array($ingredient->id, old('ingredients', $recipe->ingredients->pluck('id')->toArray())))>
                <label class="form-check-label">{{ $ingredient->name }}</label>
            </div>
        @endforeach
        @error('ingredients')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Статус</label>
        <select name="status" class="form-select">
            <option value="published" @selected(old('status', $recipe->status) == 'published')>Опубліковано</option>
            <option value="draft" @selected(old('status', $recipe->status) == 'draft')>Чернетка</option>
        </select>
    </div>

    <button class="btn btn-primary">Оновити</button>
    <a href="{{ route('recipes.index') }}" class="btn btn-secondary">Скасувати</a>
</form>
@endsection
