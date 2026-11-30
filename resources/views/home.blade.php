@extends('layouts.app')

@section('title', 'Головна сторінка')

@section('content')
    <div class="p-5 mb-4 bg-light rounded-3">
        <h1>Блог кулінарних рецептів</h1>
        <p>Лабораторна робота №7. Шаблонізатор Blade та HTML-форми.</p>
        <a href="{{ route('recipes.index') }}" class="btn btn-primary">
            Переглянути рецепти
        </a>
    </div>
@endsection
