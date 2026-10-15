<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('header-title')</title>
    @vite('resources/css/app.css')
</head>
<body>

<header>
    <div class="header-top-container">
        <div class="header-top">
            <a href="{{ route('home') }}" class="logo">
                <img src="{{ asset('images/logo.svg') }}" alt="Логотип">
                <span>Language of flowers</span>
            </a>
            <div class="auth">
                @guest
                    <a href="{{ route('login') }}">Войти</a> <span>|</span>
                    <a href="{{ route('register') }}">Зарегистрироваться</a>
                @else
                    <a href="{{ route('profile') }}">Профиль</a>
                @endguest
            </div>
        </div>
    </div>
    <div class="header-bottom-container">
        <div class="header-bottom">
            <nav>
                <a href="#">О языке цветов</a>
                <a href="#">Список цветов</a>
            </nav>
            <form class="search-container">
                <input type="search" placeholder="Поиск">
                <button type="submit" class="button">
                    <img src="{{ asset('images/search.svg') }}" alt="Поиск">
                </button>
            </form>
        </div>
    </div>
</header>

@yield('content')

<footer>
    <div class="footer-content">
        <nav class="footer-links">
            <a href="#">О языке цветов</a>
            <a href="#">Список цветов</a>
        </nav>
    </div>
</footer>
</body>
</html>
