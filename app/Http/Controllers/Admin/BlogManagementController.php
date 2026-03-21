<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogManagementController extends Controller
{
    public function index(): View
    {
        $blogs = Blog::orderBy('published_at', 'desc')
            ->paginate(15);

        return view('admin.blogs.index', compact('blogs'));
    }

    public function create(): View
    {
        return view('admin.blogs.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255', 'unique:blogs'],
            'excerpt' => ['required', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'image' => ['nullable', 'url'],
            'published_at' => ['nullable', 'date'],
        ]);

        $validated['author'] = $request->user()->name;

        Blog::create($validated);

        return redirect()->route('admin.blogs.index')
            ->with('success', 'Blog post created successfully!');
    }

    public function edit(Blog $blog): View
    {
        return view('admin.blogs.edit', compact('blog'));
    }

    public function update(Request $request, Blog $blog): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255', 'unique:blogs,title,' . $blog->id],
            'excerpt' => ['required', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'image' => ['nullable', 'url'],
            'published_at' => ['nullable', 'date'],
        ]);

        $validated['author'] = $request->user()->name;

        $blog->update($validated);

        return redirect()->route('admin.blogs.index')
            ->with('success', 'Blog post updated successfully!');
    }

    public function destroy(Blog $blog): RedirectResponse
    {
        $blog->delete();

        return redirect()->route('admin.blogs.index')
            ->with('success', 'Blog post deleted successfully!');
    }

    public function publish(Blog $blog): RedirectResponse
    {
        $blog->update(['published_at' => now()]);

        return redirect()->route('admin.blogs.index')
            ->with('success', 'Blog post published!');
    }

    public function unpublish(Blog $blog): RedirectResponse
    {
        $blog->update(['published_at' => null]);

        return redirect()->route('admin.blogs.index')
            ->with('success', 'Blog post unpublished!');
    }
}
