@extends('layouts.main')

@section('header-title')
    Список цветов
@endsection

@section('content')
    <div class="page-content">
        <section class="list-nav">
            <h2>Список цветов</h2>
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
        </section>

        @if($posts->isEmpty())
            <p>Пусто</p>
        @else
            <section class="flower-cards">
                @foreach($posts as $post)
                    <div class="flower-card">
                        <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}">
                        <p>{{ $post->title }}</p>
                        <a href="{{ route('post.view', $post) }}" class="btns-light">Узнать больше</a>
                    </div>
                @endforeach
            </section>
            @if($posts->hasPages())
                <div class="pagination">
                    <div class="pagination-content">
                        @unless($posts->onFirstPage())
                            <a href="{{ $posts->previousPageUrl() }}">
                                <img src="{{asset('images/arrow-l.svg')}}" alt="стрелка влево">
                            </a>
                        @endunless

                        @for ($i = 1; $i <= $posts->lastPage(); $i++)
                            @if ($i == $posts->currentPage())
                                <p class="active-page">{{ $i }}</p>
                            @else
                                <a href="{{ $posts->url($i) }}">
                                    <p>{{ $i }}</p>
                                </a>
                            @endif
                        @endfor

                        @unless($posts->onLastPage())
                            <a href="{{ $posts->nextPageUrl() }}">
                                <img src="{{asset('images/arrow-r.svg')}}" alt="стрелка вправо">
                            </a>
                        @endunless
                    </div>
                </div>
            @endif
        @endif
    </div>
@endsection
