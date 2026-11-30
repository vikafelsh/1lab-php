@extends('layouts.app')

@section('title', $recipe->title)

@section('content')
<h1>{{ $recipe->title }}</h1>

<p><b>Категорія:</b> {{ $recipe->category->name ?? 'Немає' }}</p>
<p><b>Опис:</b> {{ $recipe->description }}</p>
<p><b>Статус:</b> {{ $recipe->status }}</p>

<h3>Інгредієнти</h3>
<ul>
    @forelse ($recipe->ingredients as $ingredient)
        <li>{{ $ingredient->name }}</li>
    @empty
        <li>Інгредієнтів немає</li>
    @endforelse
</ul>

<a href="{{ route('recipes.index') }}" class="btn btn-secondary">
    Назад
</a>
@endsection
