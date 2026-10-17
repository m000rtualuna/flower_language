<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;

Route::get('/', [HomeController::class, 'home'])->name('home');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/profile', [ProfileController::class, 'showProfile'])->name('profile');
Route::get('/profile/edit', [ProfileController::class, 'showEdit'])->name('profile.edit');
Route::post('/profile/edit', [ProfileController::class, 'update'])->name('profile.update');
Route::get('/post/create', [PostController::class, 'create'])->name('post.create');
Route::post('/post/save', [PostController::class, 'save'])->name('post.save');
Route::get('/notifications', [PostController::class, 'notifications'])->name('notifications');
Route::post('/notifications/all-read', [PostController::class, 'notificationsAllRead'])->name('notifications.all-read');
Route::get('posts', [PostController::class, 'showPosts'])->name('posts');


