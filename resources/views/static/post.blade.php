@extends('layouts.main')

@section('header-title')
    {{ $post->title }}
@endsection

@section('content')
    <section class="flower-overview">
        <div class="section-header">
            <h2>{{ $post->title }}</h2>
            <div class="actions-group">
                @auth
                    @if(auth()->user()->role_id == 1)
                        <a href="{{ route('post.edit', $post->id) }}">Редактировать</a>
                        <form action="{{ route('post.delete', $post->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Удалить</button>
                        </form>
                    @else
                        @if($post->is_favorited)
                            <form action="{{ route('post.favorite', $post->id) }}" method="POST">
                                @csrf
                                <button type="submit">Убрать из избранного</button>
                            </form>
                        @else
                            <form action="{{ route('post.favorite', $post->id) }}" method="POST">
                                @csrf
                                <button type="submit">В избранное</button>
                            </form>
                        @endif
                    @endif
                @endauth
            </div>
        </div>
        <div class="flower-description">
            <p> {!! nl2br(e($post->description)) !!} </p>
            <div class="flower-img">
                @if($post->image)
                    <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}">
                @endif
            </div>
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
                    @auth
                        <div class="form-actions-group">
                            <p>{{ $comment->created_at->format('d.m.y H:i') }}</p> <span>|</span>

                            @if(auth()->user()->role_id == 2)
                                <button type="button" class="form-btns" onclick="toggleReplyForm({{ $comment->id }})">
                                    Ответить
                                </button>
                                <span>|</span>
                            @endif

                            @if(auth()->id() == $comment->user_id || auth()->user()->role_id == 1)
                                <form action="{{ route('comment.delete', $comment->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="form-btns">Удалить</button>
                                </form>
                            @endif
                        </div>
                    @endauth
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
@endsection
