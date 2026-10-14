@extends('layouts.main')

@section('header-title')
    Вход
@endsection

@section('content')
    <div class="form-container">
        <h2>Вход</h2>

        <form action="{{ route('login') }}" class="auth-form" method="post">
            @csrf
            <div class="form-group">
                <label for="login">Логин</label>
                <input type="text" id="login" name="login">
            </div>
            <div class="form-group">
                <label for="password">Пароль</label>
                <input type="password" id="password" name="password">
            </div>

            @if ($errors->any())
                <div class="error">
                    @foreach ($errors->all() as $error)
                        {{ $error }}<br>
                    @endforeach
                </div>
            @endif

            <input type="submit" value="Войти" class="btns-dark">
        </form>
    </div>
@endsection
