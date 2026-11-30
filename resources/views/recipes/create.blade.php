@extends('layouts.app')

@section('title', 'Додати рецепт')

@section('content')
<h1>Додати рецепт</h1>

@if ($errors->any())
    <div class="alert alert-danger">Виправте помилки у формі.</div>
@endif

<form action="{{ route('recipes.store') }}" method="POST">
    @csrf

    <x-form.input name="title" label="Назва рецепта" required />

    <x-form.input name="description" label="Опис" />

    <div class="mb-3">
        <label class="form-label">Категорія</label>
        <select name="category_id" class="form-select" required>
            <option value="">Оберіть категорію</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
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
        <select name="user_id" class="form-select" required>
            @foreach ($users as $user)
                <option value="{{ $user->id }}" @selected(old('user_id') == $user->id)>
                    {{ $user->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Інгредієнти</label>
        @foreach ($ingredients as $ingredient)
            <div class="form-check">
                <input type="checkbox" class="form-check-input"
                    name="ingredients[]" value="{{ $ingredient->id }}"
                    @checked(in_array($ingredient->id, old('ingredients', [])))>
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
            <option value="published" @selected(old('status') == 'published')>Опубліковано</option>
            <option value="draft" @selected(old('status') == 'draft')>Чернетка</option>
        </select>
    </div>

    <button type="submit" class="btn btn-success">Зберегти</button>
    <a href="{{ route('recipes.index') }}" class="btn btn-secondary">Скасувати</a>
</form>
@endsection
