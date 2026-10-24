@extends('layouts.main')

@section('header-title')
    Пользователи
@endsection

@section('content')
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
                        <button type="submit" class="btns-link">Удалить</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection
