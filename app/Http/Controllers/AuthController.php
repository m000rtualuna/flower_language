<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;
use Illuminate\Validation\Rules\Password;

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
            'login' => 'required|string|min:5|max:20|regex:/^[A-Za-z0-9_]+$/|unique:users,login',
            'password' => ['required', 'string', 'max:20', Password::min(5)
                ->mixedCase()
                ->numbers()
                ->symbols()
            ],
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
