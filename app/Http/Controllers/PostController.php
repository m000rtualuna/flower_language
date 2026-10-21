<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Post;
use App\Models\Category;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    public function postCreate()
    {
        $categories = Category::all();
        return view('static.post-create', compact('categories'));
    }


    public function postSave(Request $request)
    {
        $request->validate([
            'title' => 'required|min:1|max:255',
            'description' => 'required|min:100|max:10000',
            'category_id' => 'required|exists:categories,id',
            'image' => 'required|mimes:png,jpg,jpeg|max:2048',
            'notification' => 'boolean',
            'notification_text' => 'nullable|max:255',
        ]);

        $data = $request->only(['title', 'description', 'category_id']);
        $data['user_id'] = Auth::id();

        $path = $request->file('image')->store('posts', 'public');
        $data['image'] = $path;

        $post = Post::create($data);

        if ($request->boolean('notification')) {
            $title = 'Новая статья!';
            $description = mb_substr($post->description, 0, 500) . '...';

            User::query()
                ->each(function ($user) use ($post, $title, $description) {
                    Notification::create([
                        'user_id' => $user->id,
                        'post_id' => $post->id,
                        'title' => $title,
                        'description' => $description,
                        'is_read' => false,
                    ]);
                });
        }

        return redirect()->route('home');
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

        $posts = $query->paginate(1);
        $categories = Category::all();

        return view('static.posts', compact('posts', 'categories'));
    }


    public function postView(int $id)
    {
        $post = Post::with([
            'category',
            'comments.user',
            'comments.likes'
        ])
            ->findOrFail($id);

        $post->comments->loadCount('likes');

        $post->increment('views');

        if (Auth::check()) {
            $post->is_favorited = (bool)Auth::user()->favorites()->where('post_id', $post->id)->exists();
        } else {
            $post->is_favorited = false;
        }

        return view('static.post', compact('post'));
    }


    public function postEdit(int $id)
    {
        $post = Post::findOrFail($id);
        $categories = Category::all();
        return view('static.post-edit', compact('post', 'categories'));
    }


    public function postUpdate(Request $request, int $id)
    {
        $request->validate([
            'title' => 'required|min:1|max:255',
            'description' => 'required|min:100|max:10000',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|mimes:png,jpg,jpeg|max:2048',
        ]);

        $post = Post::findOrFail($id);

        $data = $request->only(['title', 'description', 'category_id']);

        if ($request->hasFile('image')) {
            if ($post->image) {
                \Storage::disk('public')->delete($post->image);
            }
            $data['image'] = $request->file('image')->store('posts', 'public');
        }

        $post->update($data);

        return redirect()->route('post.view', $post->id);
    }


    public function postDelete(int $id)
    {
        $post = Post::findOrFail($id);
        if ($post->image) {
            \Storage::disk('public')->delete($post->image);
        }
        $post->delete();

        return redirect()->back();
    }


    public function toggleFavorite(Request $request, int $id)
    {
        $post = Post::findOrFail($id);
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->favorites()->find($post->id)) {
            $user->favorites()->detach($post);
        } else {
            $user->favorites()->attach($post);
        }

        return back();
    }
}
