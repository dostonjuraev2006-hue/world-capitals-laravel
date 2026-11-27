<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Столицы мира')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    {{-- ===== ШАПКА: вставь сюда <header> из index.html ===== --}}
    <header>
        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <a class="navbar-brand" href="{{ route('capitals.index') }}">
                    <img src="{{ asset('images/favicon.png') }}" alt="" width="32">
                    Столицы мира
                </a>
                <div class="d-flex gap-3">
                    <a href="{{ route('capitals.index') }}">Главная</a>
                    <a href="{{ route('capitals.index') }}">Каталог</a>
                    <a href="{{ route('about') }}">О проекте</a>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('capitals.create') }}" class="btn">Добавить</a>
                    <a href="{{ route('capitals.index') }}" class="btn">Исследовать</a>
                </div>
            </div>
        </nav>
    </header>

    {{-- ===== СОДЕРЖИМОЕ СТРАНИЦЫ ===== --}}
    <main class="container py-4">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    {{-- ===== ПОДВАЛ: вставь сюда <footer> из index.html ===== --}}
    <footer class="py-4 text-center">
        Джураев Достонбек. Все права защищены! 2026
    </footer>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>