<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class HomeController extends Controller
{
    public function home()
    {
        $topPosts = Post::orderByDesc('views')->limit(3)->get();

        return view('static.home', compact('topPosts'));
    }
}
