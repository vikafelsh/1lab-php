<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Блог рецептів')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">Блог рецептів</a>
            <div class="navbar-nav">
                <a class="nav-link" href="{{ route('recipes.index') }}">Рецепти</a>
                <a class="nav-link" href="{{ route('recipes.create') }}">Додати рецепт</a>
            </div>
        </div>

<ul class="navbar-nav ms-auto">
    @guest
        <li class="nav-item">
            <a class="nav-link" href="{{ route('login') }}">Увійти</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('register') }}">Реєстрація</a>
        </li>
    @endguest

    @auth
        <li class="nav-item">
            <span class="nav-link">{{ Auth::user()->name }}</span>
        </li>
        <li class="nav-item">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-link nav-link">Вийти</button>
            </form>
        </li>
    @endauth
</ul>

    </nav>

    <div class="container">
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
