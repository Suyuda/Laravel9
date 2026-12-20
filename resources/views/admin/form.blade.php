@extends('layout')
@section('title', $product->exists ? 'Изменение товара' : 'Новый товар')
@section('content')
<a class="back" href="{{ route('admin.products.index') }}"><x-icon name="arrow-left"/>Управление товарами</a>
<h1>@yield('title')</h1>
<form class="panel fields editor" method="post" enctype="multipart/form-data" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">
    @csrf
    @if($product->exists)
        @method('PUT')
        <input type="hidden" name="revision" value="{{ old('revision', $product->revision()) }}">
    @endif
    <label>Наименование<input class="form-control" required name="name" maxlength="255" value="{{ old('name', $product->name) }}"></label>
    <div class="row g-3">
        <label class="col-md-4">Категория
            <select class="form-select" required name="category_id">
                <option value="">Выберите категорию</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </label>
        <label class="col-md-5">Производство<input class="form-control" required name="manufacturer" maxlength="120" value="{{ old('manufacturer', $product->manufacturer) }}"></label>
        <label class="col-md-3">Цена, ₽<input class="form-control" type="number" min="0.01" max="99999999.99" step="0.01" name="price" required value="{{ old('price', $product->price) }}"></label>
    </div>
    @foreach(['composition' => 'Состав', 'description' => 'Описание'] as $key => $label)
        <label>{{ $label }}<textarea class="form-control" name="{{ $key }}" maxlength="{{ $key === 'description' ? 5000 : 2000 }}" rows="3" required>{{ old($key, $product->$key) }}</textarea></label>
    @endforeach
    @if($product->exists)
        <div><img class="thumb" src="{{ asset($product->image) }}" alt="Текущее фото">
            <label><input type="checkbox" id="replace"> Заменить фото</label>
        </div>
    @endif
    <label id="upload" @if($product->exists) hidden @endif>Фото товара · JPG, PNG или WebP до 2 МБ
        <input type="file" accept="image/jpeg,image/png,image/webp" name="image" class="form-control" required @disabled($product->exists)>
    </label>
    <fieldset>
        <legend>Размерный ряд и остатки</legend>
        <p>Отметьте размеры модели и введите число пар. Укажите 0, если размер закончился. Снятие отметки удалит размер из корзин.</p>
        @php($stocks = old('stock', $product->variants->pluck('stock','size_id')->all()))
        <div class="stocks">
            @foreach($sizes as $size)
                @php($selected = isset($stocks[$size->id]))
                <div>
                    <label><input class="form-check-input toggle" type="checkbox" @checked($selected)> {{ $size->label }}</label>
                    <input class="form-control" type="number" name="stock[{{ $size->id }}]" aria-label="Остаток размера {{ $size->label }}" required min="0" max="9999" value="{{ $stocks[$size->id] ?? 0 }}" @disabled(!$selected)>
                </div>
            @endforeach
        </div>
    </fieldset>
    <div class="d-flex gap-3"><button class="btn action">Сохранить товар</button>
        <a class="btn light" href="{{ route('admin.products.index') }}">Отмена</a>
    </div>
</form>
@endsection
