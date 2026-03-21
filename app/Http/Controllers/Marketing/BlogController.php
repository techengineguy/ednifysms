<?php

namespace App\Http\Controllers\Marketing;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(): View
    {
        $blogs = Blog::whereNotNull('published_at')
            ->orderBy('published_at', 'desc')
            ->paginate(12);

        return view('marketing.blogs.index', compact('blogs'));
    }

    public function show(Blog $blog): View
    {
        $comments = $blog->comments()->latest()->get();
        $recentBlogs = Blog::whereNotNull('published_at')
            ->where('id', '!=', $blog->id)
            ->orderBy('published_at', 'desc')
            ->limit(5)
            ->get();

        return view('marketing.blogs.show', compact('blog', 'comments', 'recentBlogs'));
    }
}
