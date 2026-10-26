@extends('layouts.main')

@section('header-title')
    Ошибка
@endsection

@section('content')
    <section class="error-content">
        <h2>Ошибка 403</h2>
        <p>Доступ запрещен</p>
        <a href="{{ route('home') }}">На главную</a>
    </section>
@endsection
