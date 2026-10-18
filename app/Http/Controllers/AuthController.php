<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;

class AuthController extends Controller
{
    public function loginView()
    {
        return view('static.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('home'));
        }
        return back()->withErrors(['login' => 'Неверные логин или пароль']);
    }

    public function registerView()
    {
        return view('static.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'login' => [
                'required', 'min:5', 'max:20', 'unique:users,login', 'regex:/^[A-Za-z0-9_]+$/',
            ],
            'password' => 'required|min:5|max:20',
        ], [
            'login.required' => 'Логин обязателен для заполнения',
            'login.unique' => 'Такой логин уже занят, попробуйте другой',
            'login.regex' => 'Логин может содержать только английские буквы, цифры и символ подчёркивания',
            'login.max' => 'Логин должен содержать не более 20 символов',
            'login.min' => 'Логин должен содержать не менее 5 символов',
            'password.required' => 'Пароль обязателен для заполнения',
            'password.max' => 'Пароль должен содержать не более 20 символов',
            'password.min' => 'Пароль должен содержать не менее 5 символов',
        ]);
        $userRole = Role::where('role_name', 'user')->firstOrFail();
        $user = User::create([
            'login' => $validated['login'],
            'password' => Hash::make($validated['password']),
            'role_id' => $userRole->id,
        ]);
        Auth::login($user);
        return redirect()->route('home');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        return redirect()->route('home');
    }
}
