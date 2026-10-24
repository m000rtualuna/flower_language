<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function usersView()
    {
        if (!Auth::user() || Auth::user()->role_id !== 1) {
            abort(403);
        }
        return view('static/users', [
            'users' => User::orderBy('id')->paginate(20),
        ]);
    }

    public function userEdit(User $user)
    {
        $current = Auth::user();
        if (!$current || $current->role_id !== 1) {
            abort(403);
        }
        return view('static/user.edit', compact('user'));
    }


    public function userUpdate(Request $request, User $user)
    {
        $current = Auth::user();
        if (!$current || $current->role_id !== 1) {
            abort(403);
        }
        if ($current->id === $user->id) {
            return redirect()->back();
        }
        $request->validate([
            'role' => ['required', 'in:user,admin'],
        ]);
        $roleId = ($request->input('role') === 'admin') ? 1 : 2;
        $user->update(['role_id' => $roleId]);
        return redirect()->route('users');
    }


    public function userDelete(User $user)
    {
        if (!Auth::user() || Auth::user()->role_id !== 1) {
            abort(403);
        }
        $user->delete();
        return redirect()->back()->with('success', 'Удалено');
    }
}
