<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use App\Models\Like;
use Illuminate\Support\Facades\Auth;


class CommentController extends Controller
{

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
            'text' => $validated['text'],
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
        abort_unless(Auth::id() === $comment->user_id || Auth::user()?->getAttribute('role_id') === 1, 403);
        $comment->replies()->delete();
        $comment->delete();
        return back();
    }
}
