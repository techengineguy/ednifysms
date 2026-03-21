@extends('layouts.marketing')

@section('title', $blog->title . ' – Ednify SMS Blog')

@section('content')
<section class="hero-bg py-24 pt-28">
  <div class="hero-grid"></div>
  <div class="glow w-72 h-72 top-0 right-0 opacity-20 bg-primary"></div>
  <div class="relative max-w-3xl mx-auto px-6 text-center">
    <div class="inline-flex items-center gap-2 badge px-3 py-1 rounded-full text-xs font-semibold mb-5">
      <svg class="w-4 h-4 text-primary" fill="currentColor" viewBox="0 0 20 20">
        <path d="M5.5 13a3.5 3.5 0 01-.369-6.98 4 4 0 117.753-1.3A4.5 4.5 0 1113.5 13H11V9.413l1.293 1.293a1 1 0 001.414-1.414l-3-3a1 1 0 00-1.414 0l-3 3a1 1 0 001.414 1.414L9 9.414V13H5.5z" />
      </svg>
      {{ $blog->published_at->format('M d, Y') }}
    </div>
    <h1 class="text-5xl lg:text-6xl font-black text-white mb-4">{{ $blog->title }}</h1>
    <p class="text-slate-300 text-lg">By <span class="font-semibold text-primary">{{ $blog->author }}</span></p>
  </div>
</section>

@if ($blog->image)
  <section class="bg-slate-100 py-12">
    <div class="max-w-4xl mx-auto px-6">
      <img 
        src="{{ $blog->image }}" 
        alt="{{ $blog->title }}" 
        class="w-full rounded-2xl shadow-xl object-cover max-h-96"
      />
    </div>
  </section>
@endif

<section class="py-24 bg-white">
  <div class="max-w-6xl mx-auto px-6">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
      <!-- Main Content -->
      <div class="lg:col-span-2">
        <!-- Article Content -->
        <article class="prose prose-lg max-w-none mb-12">
          {!! nl2br(e($blog->content)) !!}
        </article>

        <!-- Author Card -->
        <div class="mt-12 pt-12 border-t-2 border-slate-200">
          <div class="flex items-center gap-6 bg-gradient-to-r from-amber-50 to-transparent p-6 rounded-2xl">
            <div class="w-20 h-20 rounded-full bg-gradient-to-br from-primary to-primary/50 flex items-center justify-center text-white font-bold text-2xl flex-shrink-0">
              {{ substr($blog->author, 0, 1) }}
            </div>
            <div>
              <p class="font-bold text-lg text-slate-900">{{ $blog->author }}</p>
              <p class="text-sm text-slate-600 mt-1">Ednify SMS Team • Published {{ $blog->published_at->diffForHumans() }}</p>
            </div>
          </div>
        </div>

        <!-- Navigation -->
        <div class="mt-12 pt-12 border-t-2 border-slate-200 flex gap-4">
          <a 
            href="{{ route('marketing.blogs.index') }}" 
            class="inline-flex items-center gap-2 px-6 py-3 rounded-xl font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Back to Blog
          </a>
        </div>
      </div>

      <!-- Sidebar -->
      <div class="lg:col-span-1">
        <!-- Recent Posts -->
        @if ($recentBlogs->isNotEmpty())
          <div class="sticky top-24 bg-slate-50 p-6 rounded-2xl border border-slate-200">
            <h3 class="text-lg font-black text-slate-900 mb-6">Recent Posts</h3>
            <div class="space-y-4">
              @foreach ($recentBlogs as $recentBlog)
                <a 
                  href="{{ route('marketing.blogs.show', $recentBlog) }}"
                  class="block p-4 rounded-xl bg-white border border-slate-200 hover:border-primary hover:shadow-md transition group"
                >
                  <p class="text-xs font-semibold text-primary uppercase tracking-wider mb-2">
                    {{ $recentBlog->published_at->format('M d, Y') }}
                  </p>
                  <p class="font-semibold text-slate-900 text-sm group-hover:text-primary transition line-clamp-2">
                    {{ $recentBlog->title }}
                  </p>
                  <p class="text-xs text-slate-500 mt-2">
                    {{ Str::limit($recentBlog->excerpt, 60) }}
                  </p>
                </a>
              @endforeach
            </div>
          </div>
        @endif

        <!-- Newsletter Signup -->
        <div class="mt-8 p-6 rounded-2xl bg-gradient-to-br from-primary to-primary/80">
          <h4 class="font-black text-white text-lg mb-2">Get Updates</h4>
          <p class="text-sm text-amber-50 mb-4">Subscribe to our newsletter for the latest insights on school communication.</p>
          <form class="space-y-3">
            <input 
              type="email"
              placeholder="your@email.com"
              class="w-full px-4 py-2 rounded-lg text-sm bg-white/90 text-slate-900 placeholder-slate-500 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-200"
            />
            <button 
              type="submit"
              class="w-full px-4 py-2 rounded-lg font-semibold text-primary bg-white hover:bg-slate-50 transition text-sm"
            >
              Subscribe
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Comments Section -->
<section class="py-24 bg-slate-50">
  <div class="max-w-3xl mx-auto px-6">
    <h2 class="text-3xl font-black text-slate-900 mb-8">Comments ({{ $comments->count() }})</h2>

    <!-- Comments List -->
    @if ($comments->isNotEmpty())
      <div class="space-y-6 mb-12">
        @foreach ($comments as $comment)
          <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm hover:shadow-md transition">
            <div class="flex items-start gap-4">
              <div class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center text-white font-bold text-lg flex-shrink-0">
                {{ substr($comment->author, 0, 1) }}
              </div>
              <div class="flex-1 min-w-0">
                <div class="flex items-center justify-between mb-2">
                  <p class="font-semibold text-slate-900">{{ $comment->author }}</p>
                  <p class="text-xs text-slate-500">{{ $comment->created_at->diffForHumans() }}</p>
                </div>
                <p class="text-slate-700 leading-relaxed">{{ $comment->content }}</p>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    @endif

    <!-- Comment Form -->
    <div class="bg-white p-8 rounded-2xl border border-slate-200 shadow-lg">
      <h3 class="text-xl font-bold text-slate-900 mb-6">Leave a Comment</h3>

      @if (session('success'))
        <div class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
          {{ session('success') }}
        </div>
      @endif

      <form action="{{ route('marketing.comments.store', $blog) }}" method="POST" class="space-y-5">
        @csrf

        <!-- Author Name -->
        <div>
          <label for="author" class="block text-sm font-semibold text-slate-900 mb-2">Your Name *</label>
          <input 
            type="text"
            name="author"
            id="author"
            placeholder="John Doe"
            class="form-input @error('author') border-red-500 @enderror"
            value="{{ old('author') }}"
            required
          />
          @error('author')
            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
          @enderror
        </div>

        <!-- Email -->
        <div>
          <label for="email" class="block text-sm font-semibold text-slate-900 mb-2">Email Address *</label>
          <input 
            type="email"
            name="email"
            id="email"
            placeholder="your@email.com"
            class="form-input @error('email') border-red-500 @enderror"
            value="{{ old('email') }}"
            required
          />
          @error('email')
            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
          @enderror
        </div>

        <!-- Comment -->
        <div>
          <label for="content" class="block text-sm font-semibold text-slate-900 mb-2">Comment *</label>
          <textarea 
            name="content"
            id="content"
            placeholder="Share your thoughts..."
            rows="5"
            class="form-input resize-none @error('content') border-red-500 @enderror"
            required
          >{{ old('content') }}</textarea>
          @error('content')
            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
          @enderror
        </div>

        <!-- Submit Button -->
        <button 
          type="submit"
          class="w-full px-6 py-3 rounded-xl font-semibold text-black bg-primary-grad hover:opacity-90 transition"
        >
          Post Comment
        </button>
      </form>
    </div>
  </div>
</section>
@endsection

