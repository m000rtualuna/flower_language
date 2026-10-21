<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class ProfileController extends Controller
{
    public function profileView()
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }
        $favorites = $user->favorites()->get();
        return view('static.profile', compact('favorites'));
    }

    public function profileEdit()
    {
        $user = Auth::user();
        return view('static.profile-edit', compact('user'));
    }

    public function profileUpdate(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if (!$user) {
            abort(403);
        }
        $validated = $request->validate([
            'login' => [
                'required',
                'min:5',
                'max:20',
                'regex:/^[A-Za-z0-9_]+$/',
                'unique:users,login,' . $user->id,
            ],
            'password' => [
                'nullable',
                'min:5',
                'max:20',
            ],
        ], [
            'login.required' => 'Логин обязателен для заполнения',
            'login.unique' => 'Такой логин уже занят, попробуйте другой',
            'login.regex' => 'Логин может содержать только английские буквы, цифры и символ подчёркивания',
            'login.max' => 'Логин должен содержать не более 20 символов',
            'login.min' => 'Логин должен содержать не менее 5 символов',
            'password.min' => 'Пароль должен содержать не менее 5 символов',
            'password.max' => 'Пароль не более 20 символов',
        ]);
        $user->login = $validated['login'];
        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }
        $user->save();
        return redirect()->route('profile');
    }

    public function profileDelete(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            abort(403);
        }
        $userId = (int)$request->input('user_id');
        if ($userId !== $user->id) {
            abort(403);
        }
        $user->delete();
        Auth::logout();
        return redirect()->route('home');
    }
}
