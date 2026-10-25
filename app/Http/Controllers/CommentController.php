<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use App\Models\Like;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Routing\Controllers\HasMiddleware;


class CommentController extends Controller implements HasMiddleware
{

    public static function middleware(): array
    {
        return [
            new Middleware('auth', only: ['commentCreate', 'replyCreate', 'toggleLike']),
        ];
    }

    public function commentCreate(Request $request, int $postId)
    {
        $validated = $request->validate([
            'text' => 'required|string|min:1|max:255',
            'parent_id' => 'nullable|integer|exists:comments,id',
        ]);
        Comment::create([
            'user_id' => Auth::id(),
            'post_id' => $postId,
            'parent_id' => $validated['parent_id'] ?? null,
            'text' => strip_tags($validated['text']),
            'likes' => 0,
        ]);
        return back();
    }

    public function replyCreate(Request $request, int $postId)
    {
        $validated = $request->validate([
            'text' => 'required|string|min:1|max:255',
            'parent_id' => 'required|integer|exists:comments,id',
        ]);
        Comment::create([
            'user_id' => Auth::id(),
            'post_id' => $postId,
            'parent_id' => $validated['parent_id'],
            'text' => strip_tags($validated['text']),
            'likes' => 0,
        ]);
        return back();
    }

    public function toggleLike(Comment $comment)
    {
        $existingLike = $comment->likes()->where('user_id', Auth::id())->first();
        if ($existingLike) {
            $existingLike->delete();
        } else {
            Like::create([
                'user_id' => Auth::id(),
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
