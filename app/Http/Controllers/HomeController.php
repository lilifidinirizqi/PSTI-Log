<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $beritaUtama = Post::with(['pengguna', 'kategori', 'comments.pengguna'])
            ->where('status', 'published')
            ->where('format', 'long_article')
            ->latest()
            ->get();

        $posts = Post::with(['pengguna', 'kategori', 'comments.pengguna'])
            ->where('status', 'published')
            ->where('format', 'quick_post')
            ->latest()
            ->get();

        $categories = Category::all();

        return view('user.home', compact('beritaUtama', 'posts', 'categories'));
    }
}