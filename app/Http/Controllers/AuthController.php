<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;

class AuthController extends Controller
{
    public function showLogin()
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

    public function showRegister()
    {
        return view('static.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'login' => 'required|min:5|max:20|unique:users,login',
            'password' => 'required|min:5|max:20',
        ], [
            'login.required' => 'Логин обязателен для заполнения',
            'login.unique' => 'Такой логин уже занят, попробуйте другой',
            'login.max', 'login.min' => 'Логин должен содержать от 5 до 20 символов',
            'password.required' => 'Пароль обязателен для заполнения',
            'password.max', 'password.min' => 'Пароль должен содержать от 5 до 20 символов',
        ]);
        $userRole = Role::where('name', 'user')->firstOrFail();
        $user = User::create([
            'login' => $validated['login'],
            'password' => Hash::make($validated['password']),
            'role_fk' => $userRole->id,
        ]);
        Auth::login($user);
        return redirect()->route('home');
    }
}
