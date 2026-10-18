<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function notifications()
    {
        $notifications = Notification::where('user_id', Auth::id())->orderByDesc('created_at')->paginate(20);
        return view('static/notifications', compact('notifications'));
    }

    public function notificationsAllRead(Request $request)
    {
        Notification::where('user_id', Auth::id())->where('is_read', false)->update([
            'is_read' => true,
        ]);
        return back();
    }
}
