@extends('layouts.main')

@section('header-title')
    {{ $post->title }}
@endsection

@section('content')
    <div class="page-container">
        <div class="title">
            <h2>{{ $post->title }}</h2>
            <div class="actions-group">
                <a href="{{ route('post.edit', $post->id) }}">Редактировать</a>
                <form action="{{ route('post.delete', $post->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Удалить</button>
                </form>
            </div>
        </div>

        <section class="main">
            <div class="main-content">
                {!! nl2br(e($post->description)) !!}
            </div>
            <div class="main-img">
                @if($post->image)
                    <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}">
                @endif
            </div>
        </section>
    </div>
@endsection
