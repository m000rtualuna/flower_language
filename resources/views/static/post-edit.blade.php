@extends('layouts.main')

@section('header-title')
    Редактирование статьи
@endsection

@section('content')
    <div class="form-container">
        <h2>Редактирование статьи</h2>

        <form action="{{ route('post.update', $post->id) }}" class="form" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="title">Заголовок</label>
                <input type="text" id="title" name="title" value="{{ old('title', $post->title) }}">
            </div>

            <div class="form-group">
                <label for="description">Описание</label>
                <textarea id="description" name="description"
                          rows="6">{{ old('description', $post->description) }}</textarea>
            </div>

            <div class="form-group">
                <label for="category_id">Категория</label>
                <select id="category_id" name="category_id">
                    <option value="" disabled>Выберите категорию</option>
                    @foreach ($categories as $cat)
                        <option
                            value="{{ $cat->id }}" {{ old('category_id', $post->category_id) == $cat->id ? 'selected' : '' }}>
                            {{ $cat->category_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="image">Изображение</label>
                @if($post->image)
                    <p>Текущее изображение:</p>
                    <img src="{{ asset('storage/' . $post->image) }}" alt="Текущее изображение">
                @endif
                <input type="file" id="image" name="image" accept="image/png,image/jpeg">
            </div>

            @if ($errors->any())
                <div class="error">
                    @foreach ($errors->all() as $error)
                        {{ $error }}<br>
                    @endforeach
                </div>
            @endif

            <input type="submit" value="Сохранить изменения" class="btns-dark">
        </form>
    </div>
@endsection
