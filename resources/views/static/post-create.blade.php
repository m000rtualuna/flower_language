@extends('layouts.main')

@section('header-title')
    Создание поста
@endsection

@section('content')
    <div class="form-container">
        <h2>Создание поста</h2>

        <form action="{{ route('post.save') }}" class="form" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label for="title">Заголовок</label>
                <input type="text" id="title" name="title">
            </div>

            <div class="form-group">
                <label for="description">Описание</label>
                <textarea id="description" name="description" rows="6"></textarea>
            </div>

            <div class="form-group">
                <label for="category_fk">Категория</label>
                <select id="category_fk" name="category_fk">
                    <option value="" disabled selected>Выберите категорию</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}">
                            {{ $cat->category_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="image">Изображение</label>
                <input type="file" id="image" name="image" accept="image/png,image/jpeg">
            </div>

            <div class="checkbox-group">
                <input type="checkbox" id="notification" name="notification" value="1">
                <label for="notification">
                    Отправить уведомление о создании статьи всем пользователям
                </label>
            </div>


            @if ($errors->any())
                <div class="error">
                    @foreach ($errors->all() as $error)
                        {{ $error }}<br>
                    @endforeach
                </div>
            @endif

            <input type="submit" value="Опубликовать" class="btns-dark">
        </form>
    </div>
@endsection
