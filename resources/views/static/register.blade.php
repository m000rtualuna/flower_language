@extends('layouts.main')

@section('header-title')
    Регистрация
@endsection

@section('content')
    <div class="form-container">
        <h2>Регистрация</h2>

        <form action="{{ route('register') }}" class="auth-form" method="post">
            @csrf
            <div class="form-group">
                <label for="login">Логин</label>
                <input type="text" id="login" name="login">

                @if ($errors->has('login'))
                    <ul class="error-list">
                        @foreach ($errors->get('login') as $message)
                            <li>{{ $message }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <div class="form-group">
                <label for="password">Пароль</label>
                <input type="password" id="password" name="password">

                @if ($errors->has('password'))
                    <ul class="error-list">
                        @foreach ($errors->get('password') as $message)
                            <li>{{ $message }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
            <input type="submit" value="Зарегистрироваться" class="btns-dark">
        </form>
    </div>
@endsection
