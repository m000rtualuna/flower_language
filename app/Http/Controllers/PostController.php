<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Notification;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function postCreate()
    {
        return view('static.post-create', [
            'categories' => Category::all(),
        ]);
    }


    public function postSave(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|min:1|max:255',
            'description' => 'required|string|min:100|max:10000',
            'category_id' => 'required|integer|exists:categories,id',
            'image' => 'required|mimes:png,jpg,jpeg|max:2048',
            'notification' => 'boolean',
            'notification_text' => 'nullable|string|max:255',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['image'] = $request->file('image')->store('posts', 'public');

        $post = Post::create($validated);

        if ($request->boolean('notification')) {
            User::query()->each(function ($user) use ($post) {
                Notification::create([
                    'user_id' => $user->id,
                    'post_id' => $post->id,
                    'title' => 'Новая статья!',
                    'description' => mb_substr($post->description, 0, 500) . '...',
                    'is_read' => false,
                ]);
            });
        }

        return redirect()->route('posts');
    }


    public function postUpdate(Request $request, int $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|min:1|max:255',
            'description' => 'required|string|min:100|max:10000',
            'category_id' => 'required|integer|exists:categories,id',
            'image' => 'nullable|mimes:png,jpg,jpeg|max:2048',
        ]);

        $post = Post::findOrFail($id);

        if ($request->hasFile('image')) {
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }
            $validated['image'] = $request->file('image')->store('posts', 'public');
        }

        $post->update($validated);

        return redirect()->route('post.view', $post->id);
    }


    public function postsView(Request $request)
    {
        $query = Post::with('category')->orderBy('title', 'asc');

        if ($q = $request->input('q')) {
            $query->where('title', 'like', '%' . $q . '%');
        }

        if ($categoryId = $request->input('category')) {
            $query->where('category_id', $categoryId);
        }

        return view('static.posts', [
            'posts' => $query->paginate(16),
            'categories' => Category::all(),
        ]);
    }


    public function postView(int $id)
    {
        $post = Post::with([
            'category',
            'comments.user',
            'comments.likes',
        ])->findOrFail($id);

        $post->comments->loadCount('likes');
        $post->increment('views');

        $post->is_favorited = Auth::check()
            ? Auth::user()->favorites()->where('post_id', $post->id)->exists()
            : false;

        return view('static.post', compact('post'));
    }


    public function postEdit(int $id)
    {
        return view('static.post-edit', [
            'post' => Post::findOrFail($id),
            'categories' => Category::all(),
        ]);
    }


    public function postDelete(int $id)
    {
        $post = Post::findOrFail($id);
        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }
        $post->delete();

        return redirect()->back();
    }


    public function toggleFavorite(int $id)
    {
        $post = Post::findOrFail($id);
        $user = Auth::user();

        if ($user->favorites()->find($post->id)) {
            $user->favorites()->detach($post);
        } else {
            $user->favorites()->attach($post);
        }

        return back();
    }
}
