@extends('layouts.admin')

@section('title', 'Blog Management – Ednify SMS')

@section('content')
<div class="min-h-screen bg-slate-50">
  <div class="max-w-7xl mx-auto px-6 py-8">
    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
      <div>
        <h1 class="text-3xl font-black text-slate-900">Blog Management</h1>
        <p class="text-slate-600 mt-2">Manage all blog posts and content</p>
      </div>
      <a href="{{ route('admin.blogs.create') }}" class="px-6 py-3 rounded-lg font-semibold text-black bg-primary-grad hover:opacity-90 transition inline-flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        Create Blog Post
      </a>
    </div>

    <!-- Success Message -->
    @if (session('success'))
      <div class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
        {{ session('success') }}
      </div>
    @endif

    <!-- Blog Table -->
    <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden shadow-sm">
      @forelse ($blogs as $blog)
        @if ($loop->first)
          <div class="overflow-x-auto">
            <table class="w-full">
              <thead class="border-b border-slate-200 bg-slate-50">
                <tr>
                  <th class="px-6 py-4 text-left text-xs font-semibold text-slate-700 uppercase tracking-wider">Title</th>
                  <th class="px-6 py-4 text-left text-xs font-semibold text-slate-700 uppercase tracking-wider">Author</th>
                  <th class="px-6 py-4 text-left text-xs font-semibold text-slate-700 uppercase tracking-wider">Status</th>
                  <th class="px-6 py-4 text-left text-xs font-semibold text-slate-700 uppercase tracking-wider">Published</th>
                  <th class="px-6 py-4 text-right text-xs font-semibold text-slate-700 uppercase tracking-wider">Actions</th>
                </tr>
              </thead>
              <tbody>
        @endif

        <tr class="border-b border-slate-100 hover:bg-slate-50 transition">
          <td class="px-6 py-4">
            <div>
              <p class="font-medium text-slate-900 truncate max-w-xs">{{ $blog->title }}</p>
              <p class="text-xs text-slate-500 mt-1">{{ Str::limit($blog->excerpt, 60) }}</p>
            </div>
          </td>
          <td class="px-6 py-4">
            <span class="text-sm text-slate-700">{{ $blog->author }}</span>
          </td>
          <td class="px-6 py-4">
            @if ($blog->published_at)
              <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                Published
              </span>
            @else
              <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                <span class="w-2 h-2 rounded-full bg-slate-400"></span>
                Draft
              </span>
            @endif
          </td>
          <td class="px-6 py-4">
            <span class="text-sm text-slate-600">
              @if ($blog->published_at)
                {{ $blog->published_at->format('M d, Y') }}
              @else
                —
              @endif
            </span>
          </td>
          <td class="px-6 py-4 text-right">
            <div class="flex items-center justify-end gap-2">
              <a href="{{ route('admin.blogs.edit', $blog) }}" class="p-2 rounded-lg text-slate-600 hover:bg-slate-100 transition" title="Edit">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
              </a>

              @if ($blog->published_at)
                <form action="{{ route('admin.blogs.unpublish', $blog) }}" method="POST" class="inline">
                  @csrf
                  <button type="submit" class="p-2 rounded-lg text-slate-600 hover:bg-slate-100 transition" title="Unpublish">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-4.803m5.596-3.856a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                  </button>
                </form>
              @else
                <form action="{{ route('admin.blogs.publish', $blog) }}" method="POST" class="inline">
                  @csrf
                  <button type="submit" class="p-2 rounded-lg text-slate-600 hover:bg-slate-100 transition" title="Publish">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                  </button>
                </form>
              @endif

              <form action="{{ route('admin.blogs.destroy', $blog) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="p-2 rounded-lg text-red-600 hover:bg-red-50 transition" title="Delete">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                  </svg>
                </button>
              </form>
            </div>
          </td>
        </tr>

        @if ($loop->last)
              </tbody>
            </table>
          </div>
        @endif
      @empty
        <div class="p-12 text-center">
          <svg class="w-16 h-16 text-slate-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
          </svg>
          <p class="text-slate-600 text-lg font-medium">No blog posts yet</p>
          <p class="text-slate-500 text-sm mt-1">Get started by creating your first blog post</p>
          <a href="{{ route('admin.blogs.create') }}" class="mt-4 inline-block px-6 py-2 rounded-lg font-semibold text-black bg-primary-grad hover:opacity-90 transition">
            Create First Blog Post
          </a>
        </div>
      @endforelse
    </div>

    <!-- Pagination -->
    @if ($blogs->hasPages())
      <div class="mt-8">
        {{ $blogs->links() }}
      </div>
    @endif
  </div>
</div>
@endsection
