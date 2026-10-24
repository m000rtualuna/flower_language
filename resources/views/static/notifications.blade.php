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

        <div class="pagination">
            <div class="pagination-content">
                @unless($notifications->onFirstPage())
                    <a href="{{ $notifications->previousPageUrl() }}">
                        <img src="{{asset('images/arrow-l.svg')}}" alt="стрелка влево">
                    </a>
                @endunless

                @for ($i = 1; $i <= $notifications->lastPage(); $i++)
                    @if ($i == $notifications->currentPage())
                        <p class="active-page">{{ $i }}</p>
                    @else
                        <a href="{{ $notifications->url($i) }}">
                            <p>{{ $i }}</p>
                        </a>
                    @endif
                @endfor

                @unless($notifications->onLastPage())
                    <a href="{{ $notifications->nextPageUrl() }}">
                        <img src="{{asset('images/arrow-r.svg')}}" alt="стрелка вправо">
                    </a>
                @endunless
            </div>
        </div>
    </section>
@endsection
