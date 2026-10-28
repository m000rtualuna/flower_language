@extends('layouts.main')

@section('header-title')
    Список цветов
@endsection

@section('content')
    <section class="flwrs-list">
        <div class="section-header">
            <h2>Все цветы</h2>
            <form action="{{ route('posts') }}" method="GET" class="filtration-form">
                <select name="category" onchange="this.form.submit()">
                    <option value="">Все категории</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->category_name }}
                        </option>
                    @endforeach
                </select>
            </form>
        </div>

        @if($posts->isEmpty())
            <p class="empty">Пусто</p>
        @else
            <div class="flower-cards">
                @foreach($posts as $post)
                    <div class="flower-card">
                        <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}">
                        <p>{{ $post->title }}</p>
                        <a href="{{ route('post.view', $post) }}" class="btns-light">О цветке</a>
                    </div>
                @endforeach
            </div>

            @if($posts->hasPages())
                <div class="pagination">
                    <div class="pagination-content">
                        @unless($posts->onFirstPage())
                            <a href="{{ $posts->previousPageUrl() }}" aria-label="Назад">
                                <span class="pagination-arrow arrow-left"></span>
                            </a>
                        @endunless

                        @for ($i = 1; $i <= $posts->lastPage(); $i++)
                            @if ($i == $posts->currentPage())
                                <p class="active-page">{{ $i }}</p>
                            @else
                                <a href="{{ $posts->url($i) }}"><p>{{ $i }}</p></a>
                            @endif
                        @endfor

                        @unless($posts->onLastPage())
                            <a href="{{ $posts->nextPageUrl() }}" aria-label="Вперёд">
                                <span class="pagination-arrow"></span>
                            </a>
                        @endunless
                    </div>
                </div>
            @endif
        @endif
    </section>
@endsection
