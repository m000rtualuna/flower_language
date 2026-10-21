@extends('layouts.main')

@section('header-title')
    Профиль
@endsection

@section('content')
    <section class="profile">
        <div class="profile-content">
            <img src="{{ asset('images/default-avatar.svg') }}" alt="default-avatar" class="default-avatar">
            <p>{{ Auth::user()->login ?? 'Гость' }}</p>
            <div class="profile-links">
                <a href="{{ route('profile.edit') }}">Редактировать</a> <span>|</span>

                <form action="{{ route('logout') }}" method="get">
                    @csrf
                    <button type="submit">Выйти</button>
                </form>
                <span>|</span>

                <form action="{{ route('profile.delete') }}" method="POST">
                    @csrf
                    <input type="hidden" name="user_id" value="{{ auth()->id() }}">
                    <button type="submit">Удалить</button>
                </form>

            </div>
        </div>
    </section>

    <section class="flowers-container">
        <h2>Избранные</h2>
        @if($favorites->isEmpty())
            <p>Пусто</p>
        @else
            <section class="flower-cards">
                @foreach($favorites as $post)
                    <div class="flower-card">
                        <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}">
                        <p>{{ $post->title }}</p>
                        <a href="{{ route('post.view', $post) }}" class="btns-light">Узнать больше</a>
                    </div>
                @endforeach
            </section>
        @endif
    </section>
@endsection
