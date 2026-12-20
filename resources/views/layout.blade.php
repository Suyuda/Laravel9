<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') — Чудо Обувь</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('assets/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/shop.css') }}">
    <script defer src="{{ asset('assets/bootstrap.bundle.min.js') }}"></script>
    <script defer src="{{ asset('assets/shop.js') }}"></script>
</head>
<body id="top">
<header class="site-header">
    <nav class="container shell topbar" aria-label="Основная навигация">
        <a class="brand" href="{{ route('catalog') }}">
            <img src="{{ asset('images/logo.png') }}" width="82" height="82" alt="">Чудо Обувь
        </a>
        <a class="navitem {{ request()->routeIs('catalog','product') ? 'current' : '' }}" href="{{ route('catalog') }}">
            <x-icon name="grid"/>Каталог
        </a>
        @guest
            <a class="navitem ms-auto" href="{{ route('login') }}"><x-icon name="person"/>Войти</a>
            <a class="btn action" href="{{ route('register') }}">Регистрация</a>
        @else
            @if(auth()->user()->role === 'admin')
                <a class="navitem {{ request()->routeIs('admin.*') ? 'current' : '' }}" href="{{ route('admin.products.index') }}">
                    <x-icon name="shop"/>Управление товарами
                </a>
            @else
                <a class="navitem {{ request()->routeIs('cart') ? 'current' : '' }}" href="{{ route('cart') }}">
                    <x-icon name="bag"/>Корзина <span class="count">{{ auth()->user()->cart()->sum('quantity') }}</span>
                </a>
            @endif
            <a class="navitem ms-auto {{ request()->routeIs('account') ? 'current' : '' }}" href="{{ route('account') }}">
                <x-icon name="person-circle"/>Личный кабинет
            </a>
            <form method="post" action="{{ route('logout') }}">@csrf
                <button class="btn light"><x-icon name="box-arrow-right"/>Выйти</button>
            </form>
        @endguest
    </nav>
</header>
<main class="container shell">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible" role="status">{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Закрыть"></button>
        </div>
    @endif
    @if(isset($errors) && $errors->any())
        <div class="alert alert-danger" role="alert">
            @foreach($errors->all() as $message)<div>{{ $message }}</div>@endforeach
        </div>
    @endif
    @yield('content')
</main>
<footer><div class="container shell d-flex justify-content-between align-items-center">
    <span>© Чудо Обувь</span><a href="#top">Наверх <x-icon name="arrow-up"/></a>
</div></footer>
</body>
</html>
