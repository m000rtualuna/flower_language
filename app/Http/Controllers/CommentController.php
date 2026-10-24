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
        $request->validate([
            'text' => 'required|min:1|max:255',
            'parent_id' => 'nullable|exists:comments,id',
        ]);
        Comment::create([
            'user_id' => Auth::id(),
            'post_id' => $postId,
            'parent_id' => $request->input('parent_id'),
            'text' => $request->input('text'),
            'likes' => 0,
        ]);
        return back();
    }

    public function replyCreate(Request $request, int $postId)
    {
        $validated = $request->validate([
            'text' => 'required|min:1|max:255',
            'parent_id' => 'required|exists:comments,id',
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

    public function toggleLike(Request $request, Comment $comment)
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
