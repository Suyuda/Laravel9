@extends('layout')
@section('title', 'Управление товарами')
@section('content')
<div class="d-flex justify-content-between flex-wrap align-items-center gap-3 mb-4">
    <h1 class="mb-0">Управление товарами</h1>
    <a class="btn action" href="{{ route('admin.products.create') }}"><x-icon name="plus-lg"/>Добавить товар</a>
</div>
<div class="table-responsive">
<table class="table align-middle">
    <thead><tr><th>Фото</th><th>Товар</th><th>Категория</th><th>Пар</th><th>Цена</th><th>Действия</th></tr></thead>
    <tbody>
    @foreach($products as $product)
        <tr>
            <td><img class="thumb" src="{{ asset($product->image) }}" alt=""></td>
            <td><a href="{{ route('product', $product) }}">{{ $product->name }}</a><br><small>{{ $product->manufacturer }}</small></td>
            <td>{{ $product->category->name }}</td>
            <td>{{ $product->stock }}</td><td>{{ rub($product->price) }}</td>
            <td><div class="d-flex gap-1">
                <a class="btn light" href="{{ route('admin.products.edit', $product) }}" aria-label="Изменить" title="Изменить"><x-icon name="pencil"/></a>
                <form method="post" action="{{ route('admin.products.destroy', $product) }}" data-confirm="Удалить товар из каталога и корзин?">
                    @csrf @method('DELETE')
                    <button class="btn remove" aria-label="Удалить" title="Удалить"><x-icon name="trash3"/></button>
                </form>
            </div></td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
@endsection
