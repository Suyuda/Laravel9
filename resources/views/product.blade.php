@extends('layout')
@section('title', $product->name)
@section('content')
<a class="back" href="{{ route('catalog') }}"><x-icon name="arrow-left"/>К каталогу</a>
<article class="detail">
    <div class="showcase"><img src="{{ asset($product->image) }}" alt="{{ $product->name }}"></div>
    <div>
        <p class="eyebrow">{{ $product->category->name }} · {{ $product->manufacturer }}</p>
        <h1>{{ $product->name }}</h1>
        <div class="d-flex align-items-center gap-3 my-4 flex-wrap">
            <strong class="fs-3">{{ rub($product->price) }}</strong>
            <span class="count">{{ $product->stock ? 'В наличии · '.pairs($product->stock) : 'Нет в наличии' }}</span>
        </div>
        <h2>Описание</h2><p>{{ $product->description }}</p>
        <h2>Состав</h2><p>{{ $product->composition }}</p>
        @php($buy = auth()->user()?->role === 'buyer' && $product->stock)
        <form method="post" action="{{ route('cart.add') }}" class="purchase">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <fieldset>
                <legend>Размер обуви</legend>
                <div class="d-flex flex-wrap gap-2">
                    @foreach($product->variants as $variant)
                        <label class="size {{ $variant->stock ? '' : 'sold' }}">
                            @if($buy)
                                <input type="radio" name="variant_id" value="{{ $variant->id }}" required data-stock="{{ $variant->stock }}"
                                    @disabled(!$variant->stock) @checked(old('variant_id') == $variant->id && $variant->stock)>
                            @endif
                            <span>{{ $variant->size->label }}</span>
                            <small>{{ $variant->stock ? $variant->stock.' шт.' : 'нет' }}</small>
                        </label>
                    @endforeach
                </div>
            </fieldset>
            @if($buy)
                <div class="buy mt-4">
                    <label>Количество<input class="form-control" type="number" min="1" max="9999" name="quantity" value="{{ old('quantity', 1) }}" required></label>
                    <button class="btn action"><x-icon name="bag"/>В корзину</button>
                </div>
            @endif
        </form>
        @guest
            <a class="btn action mt-4" href="{{ route('login', ['product' => $product->id]) }}">Войти для покупки</a>
        @endguest
        @if(auth()->user()?->role === 'admin')
            <a class="btn action mt-4" href="{{ route('admin.products.edit', $product) }}">Редактировать товар</a>
        @endif
    </div>
</article>
@endsection
