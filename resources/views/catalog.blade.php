@extends('layout')
@section('title', 'Каталог обуви')
@section('content')
<section class="intro">
    <div>
        <h1>Каталог обуви</h1>
        @guest
            <p><a href="{{ route('login') }}">Войдите</a>, чтобы искать, фильтровать и заказывать обувь.</p>
        @else
            <p>Женская, мужская и детская обувь</p>
        @endguest
    </div>
    <div class="decoration" aria-hidden="true"><img src="{{ asset('images/IMG_WS_174110.png') }}" alt=""></div>
</section>
@auth
    <form action="{{ route('catalog') }}" method="get" class="filter">
        <div class="search">
            <x-icon name="search"/>
            <input class="form-control" type="search" maxlength="255" name="q" aria-label="Поиск по названию" placeholder="Поиск по названию" value="{{ $filters['q'] ?? '' }}">
        </div>
        <select class="form-select" name="category" aria-label="Категория">
            <option value="">Все категории</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(($filters['category'] ?? '') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <select class="form-select" name="sort" aria-label="Сортировка по цене">
            <option value="">По умолчанию</option>
            <option value="asc" @selected(($filters['sort'] ?? '') === 'asc')>Сначала дешевле</option>
            <option value="desc" @selected(($filters['sort'] ?? '') === 'desc')>Сначала дороже</option>
        </select>
        <button class="btn action">Применить</button>
        <a class="btn light" href="{{ route('catalog') }}">Сбросить</a>
    </form>
@endauth
<div class="list-title"><h2>{{ array_filter($filters) ? 'Результаты поиска' : 'Все товары' }}</h2><span class="count">{{ $products->count() }}</span></div>
<div class="catalog">
    @forelse($products as $product)
        <a class="model" href="{{ route('product', $product) }}">
            <img class="photo" src="{{ asset($product->image) }}" alt="{{ $product->name }}" @if($loop->index > 3) loading="lazy" @endif>
            <div class="info">
                <h3><span>{{ $product->manufacturer }}</span> <b>|</b> {{ $product->name }}</h3>
                <dl class="facts">
                    <dt>Категория</dt><dd>{{ $product->category->name }}</dd>
                    <dt>Количество</dt><dd>{{ $product->stock ? pairs($product->stock) : 'Нет в наличии' }}</dd>
                    <dt>Состав</dt><dd>{{ $product->composition }}</dd>
                </dl>
            </div>
            <div class="price">{{ rub($product->price) }} <span><x-icon name="arrow-right"/></span></div>
        </a>
    @empty
        <div class="panel text-center"><h2>Товары не найдены</h2><a href="{{ route('catalog') }}">Показать весь каталог</a></div>
    @endforelse
</div>
@endsection
