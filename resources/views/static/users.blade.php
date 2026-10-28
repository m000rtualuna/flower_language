@extends('layouts.main')

@section('header-title')
    Пользователи
@endsection

@section('content')
    <div class="simple-title">
        <h2>Пользователи системы</h2>
    </div>

    <table>
        <thead>
        <tr>
            <th>Логин</th>
            <th>Роль</th>
            <th>Действия</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($users as $user)
            <tr>
                <td>{{ e($user->login) }}</td>

                <td>
                    <form action="{{ route('user.update', $user) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <select name="role" class="select" onchange="this.form.submit()">
                            <option value="user" {{ $user->role_id === 2 ? 'selected' : '' }}>
                                Пользователь
                            </option>
                            <option value="admin" {{ $user->role_id === 1 ? 'selected' : '' }}>
                                Админ
                            </option>
                        </select>
                    </form>
                </td>

                <td>
                    <form action="{{ route('user.delete', $user) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="form-btns">Удалить</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    @if($users->hasPages())
        <div class="pagination">
            <div class="pagination-content">
                @unless($users->onFirstPage())
                    <a href="{{ $users->previousPageUrl() }}" aria-label="Назад">
                        <span class="pagination-arrow arrow-left"></span>
                    </a>
                @endunless

                @for ($i = 1; $i <= $users->lastPage(); $i++)
                    @if ($i == $users->currentPage())
                        <p class="active-page">{{ $i }}</p>
                    @else
                        <a href="{{ $users->url($i) }}"><p>{{ $i }}</p></a>
                    @endif
                @endfor

                @unless($users->onLastPage())
                    <a href="{{ $users->nextPageUrl() }}" aria-label="Вперёд">
                        <span class="pagination-arrow"></span>
                    </a>
                @endunless
            </div>
        </div>
    @endif
@endsection
