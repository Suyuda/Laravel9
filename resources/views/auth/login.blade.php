@extends('layout')
@section('title', 'Вход')
@section('content')
<section class="panel auth-form">
    <h1>Вход</h1>
    <form method="post" action="{{ route('login') }}" class="fields">
        @csrf
        @if(request()->integer('product') > 0)
            <input type="hidden" name="product" value="{{ request()->integer('product') }}">
        @endif
        <label>Электронная почта<input type="email" name="email" value="{{ old('email') }}" class="form-control" required maxlength="255" autocomplete="email"></label>
        <label>Пароль<input type="password" name="password" class="form-control" required autocomplete="current-password"></label>
        <button class="btn action">Войти</button>
    </form>
    <p class="mt-4 mb-0">Нет аккаунта? <a href="{{ route('register') }}">Зарегистрироваться</a></p>
</section>
@endsection
