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
            'title' => 'required|min:1|max:255',
            'description' => 'required|min:100|max:10000',
            'category_id' => 'required|exists:categories,id',
            'image' => 'required|mimes:png,jpg,jpeg|max:2048',
            'notification' => 'boolean',
            'notification_text' => 'nullable|max:255',
        ], [
            'title.required' => 'Заголовок обязателен для заполнения',
            'title.max' => 'Заголовок должен содержать не более 255 символов',
            'description.required' => 'Описание обязательно для заполнения',
            'description.min' => 'Описание должно содержать не менее 100 символов',
            'description.max' => 'Описание должно содержать не более 10000 символов',
            'category_id.required' => 'Выберите категорию',
            'category_id.exists' => 'Выбранная категория не существует',
            'image.required' => 'Загрузите изображение',
            'image.mimes' => 'Изображение должно быть в формате PNG, JPG или JPEG',
            'image.max' => 'Размер изображения не должен превышать 2 МБ',
            'notification.boolean' => 'Некорректное значение уведомления',
            'notification_text.max' => 'Текст уведомления должен содержать не более 255 символов',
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

        return view('static.posts', [
            'posts' => $query->paginate(1),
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


    public function postUpdate(Request $request, int $id)
    {
        $validated = $request->validate([
            'title' => 'required|min:1|max:255',
            'description' => 'required|min:100|max:10000',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|mimes:png,jpg,jpeg|max:2048',
        ], [
            'title.required' => 'Заголовок обязателен для заполнения',
            'title.max' => 'Заголовок должен содержать не более 255 символов',
            'description.required' => 'Описание обязательно для заполнения',
            'description.min' => 'Описание должно содержать не менее 100 символов',
            'description.max' => 'Описание должно содержать не более 10000 символов',
            'category_id.required' => 'Выберите категорию',
            'category_id.exists' => 'Выбранная категория не существует',
            'image.mimes' => 'Изображение должно быть в формате PNG, JPG или JPEG',
            'image.max' => 'Размер изображения не должен превышать 2 МБ',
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
