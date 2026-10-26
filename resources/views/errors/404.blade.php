@extends('layouts.main')

@section('header-title')
    Ошибка
@endsection

@section('content')
    <section class="error-content">
        <h2>Ошибка 404</h2>
        <p>Страница не найдена</p>
        <a href="{{ route('home') }}">На главную</a>
    </section>
@endsection
