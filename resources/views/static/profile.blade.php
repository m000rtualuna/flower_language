@extends('layouts.main')

@section('header-title')
    Профиль
@endsection

@section('content')

    <section class="flwrs-list">
        <div class="section-header">
            <h2>Пользователь: {{ Auth::user()->login ?? 'Гость' }}</h2>
            <div class="actions-group">
                <a href="{{ route('profile.edit') }}">Редактировать</a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit">Выйти</button>
                </form>
            </div>
        </div>

        <div class="favorites">
            <h2>Избранные</h2>
            @if($favorites->isEmpty())
                <p class="empty">Тут появятся статьи, которые вам понравятся</p>
            @else
                <section class="flower-cards">
                    @foreach($favorites as $post)
                        <div class="flower-card">
                            <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}">
                            <p>{{ $post->title }}</p>
                            <a href="{{ route('post.view', $post) }}" class="btns-light">О цветке</a>
                        </div>
                    @endforeach
                </section>
            @endif
        </div>
    </section>
@endsection
