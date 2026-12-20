@extends('layout')
@section('title', 'Личный кабинет')
@section('content')
<h1>Личный кабинет</h1>
<p class="mb-4">{{ auth()->user()->full_name }} · {{ auth()->user()->email }}</p>
<div class="list-title"><h2>{{ auth()->user()->role === 'admin' ? 'Все заказы' : 'Мои заказы' }}</h2><span class="count">{{ $orders->count() }}</span></div>
@forelse($orders as $order)
    <article class="panel">
        <div class="d-flex justify-content-between align-items-baseline flex-wrap">
            <h2>Заказ №{{ $order->id }}</h2>
            <time datetime="{{ $order->created_at->toAtomString() }}">{{ $order->created_at->format('d.m.Y H:i') }}</time>
        </div>
        <p>{{ $order->customer }}</p>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead><tr><th>Товар</th><th>Размер</th><th>Цена за пару</th><th>Количество</th><th>Сумма</th></tr></thead>
                <tbody>
                @foreach($order->items as $line)
                    <tr><td>{{ $line->name }}</td><td>{{ $line->size }}</td><td>{{ rub($line->price) }}</td><td>{{ $line->quantity }}</td><td>{{ rub($line->subtotal) }}</td></tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="text-end fw-bold fs-5">Итого &nbsp; {{ rub($order->total) }}</div>
    </article>
@empty
    <p>Заказов пока нет. <a href="{{ route('catalog') }}">Перейти в каталог</a></p>
@endforelse
@endsection
