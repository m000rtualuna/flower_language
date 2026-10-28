@extends('layouts.main')

@section('header-title')
    Уведомления
@endsection

@section('content')
    <section class="notifications">
        <div class="section-header">
            <h2>Уведомления</h2>
            <form action="{{ route('notifications.all-read') }}" method="POST">
                @csrf
                <button type="submit">Отметить все как прочитанные</button>
            </form>
        </div>

        @if($notifications->isEmpty())
            <p class="empty">Новых уведомлений нет</p>
        @else
            @foreach($notifications as $notif)
                <div class="notifications-content">
                    <p>{{ e($notif->title) }}</p>
                    <div class="post-link">
                        <span>{{ e($notif->description) }}</span>
                        <a href="{{ route('notifications.read', $notif) }}">Читать далее</a>
                    </div>
                    <p>{{ $notif->created_at->diffForHumans() }}</p>
                </div>
            @endforeach
        @endif
    </section>
@endsection
