@extends('layouts.main')

@section('header-title')
    {{ $post->title }}
@endsection

@section('content')
    <section class="flower-overview">
        <div class="section-header">
            <h1>{{ $post->title }}</h1>
            <div class="actions-group">
                @if(auth()->check() && auth()->user()->role_id == 1)
                    <a href="{{ route('post.edit', $post->id) }}">Редактировать</a>
                    <form action="{{ route('post.delete', $post->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Удалить</button>
                    </form>
                @endif
            </div>

            @if(auth()->guest() || auth()->user()->role_id !== 1)
                <form action="{{ route('post.favorite', $post->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-favorite">
                        @auth
                            {{ $post->is_favorited ? 'Удалить из избранного' : 'В избранное' }}
                        @else
                            В избранное
                        @endauth
                    </button>
                </form>
            @endif

        </div>
        <div class="flower-description">
            <p> {!! nl2br(e($post->description)) !!} </p>
        </div>
    </section>


    <section class="comments">
        <h2>Комментарии</h2>
        @if(!auth()->check() || auth()->user()->role_id != 1)
            <form class="add-comment-form" action="{{ route('comment.create', $post->id) }}" method="POST">
                @csrf
                <textarea name="text" rows="3" placeholder="Напишите что-нибудь"></textarea>
                <button type="submit" class="btns-dark">Отправить</button>
            </form>
        @endif

        @if($errors->any())
            <div class="errors">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @forelse($post->comments as $comment)
            <div class="comment">
                <div class="comment-info">
                    <p>&#64;{{ $comment->user->login ?? 'Удалённый пользователь' }}</p>
                    @if($comment->parent)
                        <p>&#64;{{ $comment->parent->user->login ?? 'Удалённый пользователь' }}, {{ $comment->text }}</p>
                    @else
                        <p>{{ $comment->text }}</p>
                    @endif
                    <div class="form-actions-group">
                        <p>{{ $comment->created_at->format('d.m.y H:i') }}</p>

                        @if(!auth()->check() || auth()->user()->role_id != 1)
                            <button type="button" class="form-btns" onclick="toggleReplyForm({{ $comment->id }})">
                                Ответить
                            </button>
                        @endif

                        @if(auth()->check() && (auth()->id() == $comment->user_id || auth()->user()->role_id == 1))
                            <form action="{{ route('comment.delete', $comment->id) }})" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="form-btns">Удалить</button>
                            </form>
                        @endif
                    </div>
                </div>

                <form action="{{ route('comment.like', $comment->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="form-btns like-btn">
                        {{ ($comment->likes_count ?? 0) > 0 ? '+' . $comment->likes_count : '0' }}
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
        @empty
            <p class="empty">Пока никто не поделился мнением</p>
        @endforelse

        <script>
            function toggleReplyForm(id) {
                const f = document.getElementById('reply-form-' + id);
                f.style.display = f.style.display === 'none' ? 'block' : 'none';
            }
        </script>
    </section>
@endsection
