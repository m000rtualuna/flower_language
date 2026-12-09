<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CommentController;
use App\Http\Middlewares\RoleMiddleware;

Route::middleware(RoleMiddleware::class . ':1')->group(function () {
    Route::get('/post/create', [PostController::class, 'postCreate'])->name('post.create');
    Route::post('/post/save', [PostController::class, 'postSave'])->name('post.save');
    Route::get('/post/{id}/edit', [PostController::class, 'postEdit'])->name('post.edit');
    Route::post('/post/{id}', [PostController::class, 'postUpdate'])->name('post.update');
    Route::post('/post/{id}/delete', [PostController::class, 'postDelete'])->name('post.delete');

    Route::get('users', [UserController::class, 'usersView'])->name('users');
    Route::get('users/{user}/edit', [UserController::class, 'userEdit'])->name('user.edit');
    Route::post('users/{user}', [UserController::class, 'userUpdate'])->name('user.update');
    Route::post('users/{user}/delete', [UserController::class, 'userDelete'])->name('user.delete');
});

Route::get('/', [HomeController::class, 'home'])->name('home');
Route::get('/posts', [PostController::class, 'postsView'])->name('posts');
Route::get('/post/{id}', [PostController::class, 'postView'])->name('post.view');

Route::get('/register', [AuthController::class, 'registerView'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::get('/login', [AuthController::class, 'loginView'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/profile', [ProfileController::class, 'profileView'])->name('profile');
    Route::get('/profile/edit', [ProfileController::class, 'profileEdit'])->name('profile.edit');
    Route::post('/profile/edit', [ProfileController::class, 'profileUpdate'])->name('profile.update');
    Route::post('/profile/delete', [ProfileController::class, 'profileDelete'])->name('profile.delete');

    Route::post('/post/{id}/favorite', [PostController::class, 'toggleFavorite'])->name('post.favorite');
    Route::post('/comment/{comment}/delete', [CommentController::class, 'commentDelete'])->name('comment.delete');

    Route::middleware(RoleMiddleware::class . ':2')->group(function () {
        Route::get('/notifications', [NotificationController::class, 'notifications'])->name('notifications');
        Route::post('/notifications/all-read', [NotificationController::class, 'notificationsAllRead'])->name('notifications.all-read');
        Route::get('/notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.read');

        Route::post('/post/{postId}/comment', [CommentController::class, 'commentCreate'])->name('comment.create');
        Route::post('/posts/{postId}/reply', [CommentController::class, 'replyCreate'])->name('comment.reply');
        Route::post('/comment/{comment}/like', [CommentController::class, 'toggleLike'])->name('comment.like');
    });
});
