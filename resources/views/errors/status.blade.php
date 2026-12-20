@extends('layout')
@section('title', $heading)
@section('content')
<section class="panel text-center">
    <h1>{{ $heading }}</h1>
    <p>{{ $detail }}</p>
    <a class="btn action" href="{{ route('catalog') }}">Перейти в каталог</a>
</section>
@endsection
