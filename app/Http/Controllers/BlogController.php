<?php

namespace App\Http\Controllers;

use App\Models\Blog;

class BlogController extends Controller
{
    public function index()
    {
        $posts = Blog::where('is_published', true)->latest()->get();
        return view('frontend.blog.index', compact('posts'));
    }

    public function show(string $slug)
    {
        $post = Blog::where('slug', $slug)->where('is_published', true)->firstOrFail();
        return view('frontend.blog.show', compact('post'));
    }
}
