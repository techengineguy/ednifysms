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
        return view('marketing.blogs.show', compact('blog'));
    }
}
