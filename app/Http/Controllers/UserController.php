<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function usersView()
    {
        return view('static/users', [
            'users' => User::orderBy('id')->paginate(10),
        ]);
    }

    public function userEdit(User $user)
    {
        return view('static/user.edit', compact('user'));
    }

    public function userUpdate(Request $request, User $user)
    {
        if (Auth::id() === $user->id) {
            return back();
        }
        $validated = $request->validate([
            'role' => ['required', 'in:user,admin'],
        ]);
        $user->update([
            'role_id' => $validated['role'] === 'admin' ? 1 : 2,
        ]);
        return redirect()->route('users');
    }

    public function userDelete(User $user)
    {
        if (Auth::user()->id === $user->id) {
            return redirect()->back();
        }
        $user->delete();
        return redirect()->back();
    }
}
