<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $posts = Post::with(['pengguna', 'kategori', 'comments.pengguna'])
            ->where('status', 'published')
            ->get();
        $categories = Category::all();

        return view('user.home', compact('posts', 'categories'));
    }
}