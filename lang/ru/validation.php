<?php

return [
    'required' => 'Поле «:attribute» обязательно для заполнения.',
    'string' => 'Поле «:attribute» должно быть строкой.',
    'boolean' => 'Поле «:attribute» должно содержать true или false.',
    'regex' => 'Поле «:attribute» может содержать только английские буквы, цифры и символ подчёркивания.',
    'unique' => 'Такой «:attribute» уже занят, попробуйте другой.',
    'exists' => 'Выбранное значение поля «:attribute» не существует.',
    'mimes' => 'Поле «:attribute» должно быть файлом в формате PNG, JPG или JPEG.',
    'uploaded' => 'Не удалось загрузить файл «:attribute».',

    'min' => [
        'string' => 'Поле «:attribute» должно содержать не менее :min символов.',
        'numeric' => 'Поле «:attribute» должно быть не менее :min.',
        'file' => 'Размер файла «:attribute» не должен быть менее :min КБ.',
    ],
    'max' => [
        'string' => 'Поле «:attribute» должно содержать не более :max символов.',
        'numeric' => 'Поле «:attribute» должно быть не более :max.',
        'file' => 'Размер файла «:attribute» не должен превышать :max КБ.',
    ],

    'attributes' => [
        'login' => 'Логин',
        'password' => 'Пароль',
        'title' => 'Заголовок',
        'description' => 'Описание',
        'category_id' => 'Категория',
        'image' => 'Изображение',
        'notification' => 'Уведомление',
        'notification_text' => 'Текст уведомления',
        'text' => 'Текст комментария',
        'parent_id' => 'Родительский комментарий',
    ],
];
