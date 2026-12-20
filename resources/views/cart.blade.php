@extends('layout')
@section('title', 'Корзина')
@section('content')
<h1>Корзина</h1>
<a class="back" href="{{ route('catalog') }}"><x-icon name="arrow-left"/>Продолжить покупки</a>
@if($items->isEmpty())
    <div class="panel text-center"><h2>Корзина пока пуста</h2>Выберите модель и размер в каталоге.</div>
@else
    @foreach($items as $item)
        @php($v = $item->variant)
        <article class="panel cart-row">
            <img class="thumb" src="{{ asset($v->product->image) }}" alt="">
            <div>
                <h2><a href="{{ route('product', $v->product) }}">{{ $v->product->name }}</a></h2>
                <p class="mb-1">Размер {{ $v->size->label }} · В наличии {{ $v->stock }} шт.</p>
                <small>{{ rub($v->product->price) }} за пару</small>
                @if($item->quantity > $v->stock)
                    <div class="text-danger">Уменьшите количество или удалите позицию.</div>
                @endif
            </div>
            <form class="quantity" method="post" action="{{ route('cart.update', $v) }}">
                @csrf @method('PATCH')
                <label>Количество<input class="form-control" type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $v->stock }}" required @disabled(!$v->stock)></label>
                <button class="btn light" @disabled(!$v->stock)>Сохранить</button>
            </form>
            <strong>{{ rub($item->subtotal) }}</strong>
            <form method="post" action="{{ route('cart.remove', $v) }}">@csrf @method('DELETE')
                <button class="btn remove" title="Удалить позицию" aria-label="Удалить позицию"><x-icon name="trash3"/></button>
            </form>
        </article>
    @endforeach
    <section class="summary">
        <h2>Итого &nbsp; {{ rub($total) }}</h2>
        <form method="post" action="{{ route('cart.clear') }}">@csrf @method('DELETE')
            <button class="btn light">Отказаться от заказа</button>
        </form>
        <form method="post" action="{{ route('checkout') }}" id="checkout">@csrf
            <input type="hidden" name="revision" value="{{ $revision }}">
            <button class="btn action" @disabled(!$available)>Оформить заказ</button>
        </form>
    </section>
    <p class="mt-3" id="unsaved" hidden>Сохраните изменения количества перед оформлением заказа.</p>
@endif
@endsection
