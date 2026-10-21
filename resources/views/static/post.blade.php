@extends('layouts.main')

@section('header-title')
    {{ $post->title }}
@endsection

@section('content')
    <div class="page-content">
        <div class="title">
            <h2>{{ $post->title }}</h2>
            <div class="actions-group">
                <a href="{{ route('post.edit', $post->id) }}">Редактировать</a>
                <form action="{{ route('post.delete', $post->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Удалить</button>
                </form>

                @if(Auth::check())
                    <form action="{{ route('post.favorite', $post->id) }}" method="POST">
                        @csrf
                        @if($post->is_favorited)
                            <button type="submit">Убрать из избранного</button>
                        @else
                            <button type="submit">В избранное</button>
                        @endif
                    </form>
                @endif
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


        <section class="comments">
            <h2>Комментарии</h2>

            <form class="add-comment-form" action="{{ route('comment.create', $post->id) }}" method="POST">
                @csrf
                <textarea name="text" rows="3" placeholder="Напишите что-нибудь"></textarea>
                <button type="submit" class="btns-dark">Отправить</button>
            </form>

            @foreach($post->comments as $comment)
                <div class="comment">
                    <div class="comment-info">
                        <p>{{ $comment->user->login ?? 'Гость' }}</p>
                        @if($comment->parent)
                            <p>{{ $comment->parent->user->login ?? 'Гость' }}, {{ $comment->text }}</p>
                        @else
                            <p>{{ $comment->text }}</p>
                        @endif
                        <div class="form-actions-group">
                            <p>{{ $comment->created_at->format('d.m.y H:i') }}</p> <span>|</span>

                            <button type="button" class="form-btns" onclick="toggleReplyForm({{ $comment->id }})">
                                Ответить
                            </button>
                            <span>|</span>

                            <form action="{{ route('comment.delete', $comment->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="form-btns">Удалить</button>
                            </form>
                        </div>
                    </div>

                    <form action="{{ route('comment.like', $comment->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="like" name="like">
                            {{ $comment->likes_count ?? 0 }}
                        </button>
                    </form>
                </div>
                <form id="reply-form-{{ $comment->id }}" class="add-comment-form"
                      action="{{ route('comment.reply', ['postId' => $post->id]) }}" method="POST"
                      style="display:none">
                    @csrf
                    <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                    <textarea name="text" rows="2"></textarea>
                    <button type="submit" class="btns-dark">Отправить</button>
                </form>
            @endforeach

            <script>
                function toggleReplyForm(id) {
                    const f = document.getElementById('reply-form-' + id);
                    f.style.display = f.style.display === 'none' ? 'block' : 'none';
                }
            </script>
        </section>
    </div>
@endsection
