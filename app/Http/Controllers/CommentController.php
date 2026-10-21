<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function commentCreate(Request $request, int $postId)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }
        $request->validate([
            'text' => 'required|min:1|max:255',
            'parent_id' => 'nullable|exists:comments,id',
        ]);
        Comment::create([
            'user_id' => $user->id,
            'post_id' => $postId,
            'parent_id' => $request->input('parent_id'),
            'text' => $request->input('text'),
            'likes' => 0,
        ]);
        return back();
    }

    public function replyCreate(Request $request, int $postId)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }
        $validated = $request->validate([
            'text' => 'required|min:1|max:255',
            'parent_id' => 'required|exists:comments,id',
        ]);
        Comment::create([
            'user_id' => $user->id,
            'post_id' => $postId,
            'parent_id' => $validated['parent_id'],
            'text' => $validated['text'],
            'likes' => 0,
        ]);
        return back();
    }

    public function toggleLike(Request $request, Comment $comment)
    {
        $userId = auth()->id();
        $existingLike = $comment->likes()->where('user_id', $userId)->first();
        if ($existingLike) {
            $existingLike->delete();
        } else {
            \App\Models\Like::create([
                'user_id' => $userId,
                'comment_id' => $comment->id,
            ]);
        }
        return back();
    }

    public function commentDelete(Comment $comment)
    {
        $comment->replies()->delete();
        $comment->delete();
        return back();
    }
}
