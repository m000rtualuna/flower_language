@extends('layouts.main')

@section('header-title')
    Регистрация
@endsection

@section('content')
    <div class="form-container">
        <h2>Регистрация</h2>

        <form action="{{ route('register.post') }}" class="form" method="post">
            @csrf
            <div class="form-group">
                <label for="login">Логин</label>
                <input type="text" id="login" name="login">
                @error('login') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="password">Пароль</label>
                <input type="password" id="password" name="password">
                @error('password') <div class="error">{{ $message }}</div> @enderror
            </div>
            <input type="submit" value="Зарегистрироваться" class="btns-dark">
        </form>
    </div>
@endsection
