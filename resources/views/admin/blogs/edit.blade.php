@extends('layouts.admin')

@section('title', 'Edit Blog Post – Ednify SMS')

@section('content')
<div class="min-h-screen bg-slate-50">
  <div class="max-w-3xl mx-auto px-6 py-8">
    <!-- Header -->
    <div class="mb-8">
      <a href="{{ route('admin.blogs.index') }}" class="inline-flex items-center gap-2 text-primary hover:opacity-80 transition mb-4">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg>
        Back to Blogs
      </a>
      <h1 class="text-3xl font-black text-slate-900">Edit Blog Post</h1>
      <p class="text-slate-600 mt-2">Update and manage your blog post</p>
    </div>

    <!-- Status Badge -->
    <div class="mb-6 rounded-lg border px-4 py-3 @if($blog->published_at) border-emerald-200 bg-emerald-50 @else border-slate-200 bg-slate-50 @endif">
      <p class="text-sm font-semibold @if($blog->published_at) text-emerald-800 @else text-slate-700 @endif">
        @if($blog->published_at)
          ✓ Published on {{ $blog->published_at->format('F d, Y') }}
        @else
          📝 This post is saved as a draft
        @endif
      </p>
    </div>

    <!-- Form -->
    <form action="{{ route('admin.blogs.update', $blog) }}" method="POST" class="bg-white rounded-2xl border border-slate-100 shadow-sm p-8">
      @csrf
      @method('PUT')

      <!-- Title -->
      <div class="mb-6">
        <label class="block text-sm font-semibold text-slate-900 mb-2">Blog Title *</label>
        <input 
          type="text" 
          name="title" 
          required
          value="{{ old('title', $blog->title) }}"
          placeholder="Enter blog post title"
          class="form-input @error('title') border-red-500 @enderror"
        />
        @error('title')
          <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>

      <!-- Excerpt -->
      <div class="mb-6">
        <label class="block text-sm font-semibold text-slate-900 mb-2">Excerpt *</label>
        <textarea 
          name="excerpt" 
          required
          rows="3"
          placeholder="Brief summary of the blog post (max 500 characters)"
          class="form-input @error('excerpt') border-red-500 @enderror"
        >{{ old('excerpt', $blog->excerpt) }}</textarea>
        @error('excerpt')
          <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>

      <!-- Content -->
      <div class="mb-6">
        <label class="block text-sm font-semibold text-slate-900 mb-2">Content *</label>
        <textarea 
          name="content" 
          required
          rows="12"
          placeholder="Write your blog content here. Use line breaks for paragraphs."
          class="form-input font-mono text-sm @error('content') border-red-500 @enderror"
        >{{ old('content', $blog->content) }}</textarea>
        @error('content')
          <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
        <p class="text-xs text-slate-500 mt-2">💡 Tip: Use multiple line breaks to create paragraphs</p>
      </div>

      <!-- Image URL -->
      <div class="mb-6">
        <label class="block text-sm font-semibold text-slate-900 mb-2">Featured Image URL</label>
        <input 
          type="url" 
          name="image" 
          value="{{ old('image', $blog->image) }}"
          placeholder="https://example.com/image.jpg"
          class="form-input @error('image') border-red-500 @enderror"
        />
        @error('image')
          <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
        <p class="text-xs text-slate-500 mt-2">Leave empty to use a default placeholder</p>
      </div>

      <!-- Published Date -->
      <div class="mb-6">
        <label class="block text-sm font-semibold text-slate-900 mb-2">Publish Date</label>
        <input 
          type="date" 
          name="published_at" 
          value="{{ old('published_at', $blog->published_at?->format('Y-m-d')) }}"
          class="form-input @error('published_at') border-red-500 @enderror"
        />
        @error('published_at')
          <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
        <p class="text-xs text-slate-500 mt-2">Leave empty to save as draft. You can publish it later.</p>
      </div>

      <!-- Actions -->
      <div class="flex gap-3 pt-6 border-t border-slate-200">
        <a href="{{ route('admin.blogs.index') }}" class="px-6 py-3 rounded-lg font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition">
          Cancel
        </a>
        <button type="submit" class="px-6 py-3 rounded-lg font-semibold text-black bg-primary-grad hover:opacity-90 transition">
          Save Changes
        </button>
      </div>
    </form>
  </div>
</div>
@endsection
