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
            <p>Нет уведомлений</p>
        @else
            @foreach($notifications as $notif)
                <div class="notifications-content">
                    <p>{{ e($notif->title) }}</p>
                    <p>{{ $notif->created_at->diffForHumans() }}</p>
                    <p>{{ e($notif->description) }}</p>
                </div>
            @endforeach
        @endif
    </section>

@endsection
