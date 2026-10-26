@extends('layouts.main')

@section('header-title')
    Редактирование профиля
@endsection

@section('content')
    <div class="form-container">
        <h2>Редактирование профиля</h2>

        <form action="{{ route('profile.update') }}" class="form" method="post">
            @csrf
            <div class="form-group">
                <label for="login">Логин</label>
                <input type="text" id="login" name="login" value="{{ old('login', $user->login) }}">

                @if ($errors->has('login'))
                    <ul class="error-list">
                        @foreach ($errors->get('login') as $message)
                            <li>{{ $message }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <div class="form-group">
                <label for="password">Пароль (оставьте поле пустым, чтобы не менять)</label>
                <input type="password" id="password" name="password">

                @if ($errors->has('password'))
                    <ul class="error-list">
                        @foreach ($errors->get('password') as $message)
                            <li>{{ $message }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <button type="submit" class="btns-dark">Сохранить изменения</button>

            <form action="{{ route('profile.delete') }}" method="POST">
                @csrf
                <input type="hidden" name="user_id" value="{{ auth()->id() }}">
                <button type="submit" class="btns-dark">Удалить аккаунт</button>
            </form>
        </form>
    </div>
@endsection
