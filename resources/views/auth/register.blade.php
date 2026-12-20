@extends('layout')
@section('title', 'Регистрация')
@section('content')
<section class="panel auth-form">
    <h1>Регистрация</h1>
    <form method="post" action="{{ route('register') }}" class="fields">
        @csrf
        @foreach(['surname' => 'Фамилия', 'name' => 'Имя', 'patronymic' => 'Отчество', 'email' => 'Электронная почта'] as $key => $label)
            <label>{{ $label }}
                <input type="{{ $key === 'email' ? 'email' : 'text' }}" name="{{ $key }}" value="{{ old($key) }}" maxlength="{{ $key === 'email' ? 255 : 80 }}" class="form-control" required>
            </label>
        @endforeach
        <label>Пароль<input type="password" name="password" placeholder="Не менее 8 символов" class="form-control" minlength="8" maxlength="72" required autocomplete="new-password"></label>
        <label>Повторите пароль<input type="password" name="password_confirmation" class="form-control" minlength="8" maxlength="72" required autocomplete="new-password"></label>
        <button class="btn action">Зарегистрироваться</button>
    </form>
    <p class="mt-4 mb-0">Уже есть аккаунт? <a href="{{ route('login') }}">Войти</a></p>
</section>
@endsection
