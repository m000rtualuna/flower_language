@extends('layouts.main')

@section('header-title')
    Профиль
@endsection

@section('content')
    <section class="profile">
        <div class="profile-content">
            <img src="{{ asset('images/default-avatar.svg') }}" alt="default-avatar" class="default-avatar">
            <p>{{ Auth::user()->login ?? 'Гость' }}</p>
            <div class="profile-links">
                <a href="{{ route('profile.edit') }}">Редактировать</a> <span>|</span>
                <form action="{{ route('logout') }}" method="get">
                    @csrf
                    <button type="submit">Выйти</button>
                </form>
            </div>
        </div>
    </section>

    <section class="flowers-container">
        <h2>Избранные</h2>
    </section>
@endsection
