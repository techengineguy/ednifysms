@extends('layouts.marketing')

@section('title', 'Ednify SMS – Blog')

@section('content')
<section class="hero-bg py-24 pt-28">
  <div class="hero-grid"></div>
  <div class="glow w-72 h-72 top-0 right-0 opacity-20 bg-primary"></div>
  <div class="relative max-w-7xl mx-auto px-6 text-center">
    <div class="inline-flex items-center gap-2 badge px-3 py-1 rounded-full text-xs font-semibold mb-5">Latest Insights</div>
    <h1 class="text-5xl lg:text-6xl font-black text-white mb-4">Our Blog</h1>
    <p class="text-slate-300 text-xl max-w-xl mx-auto">Stay updated with the latest news, tips, and updates from Ednify SMS.</p>
  </div>
</section>

<section class="py-24 bg-white">
  <div class="max-w-7xl mx-auto px-6">
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
      @forelse ($blogs as $blog)
        <article class="group rounded-2xl border border-slate-100 overflow-hidden hover:shadow-lg transition">
          @if ($blog->image)
            <div class="h-48 overflow-hidden bg-slate-100">
              <img 
                src="{{ $blog->image }}" 
                alt="{{ $blog->title }}" 
                class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
              />
            </div>
          @else
            <div class="h-48 bg-gradient-to-br from-primary/20 to-primary/10 flex items-center justify-center">
              <svg class="w-16 h-16 text-primary/30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
              </svg>
            </div>
          @endif

          <div class="p-6">
            <div class="flex items-center gap-2 mb-3">
              <span class="text-xs font-semibold text-primary uppercase tracking-wider">
                {{ $blog->published_at->format('M d, Y') }}
              </span>
              <span class="text-xs text-slate-500">•</span>
              <span class="text-xs text-slate-500">{{ $blog->author }}</span>
            </div>

            <h3 class="text-xl font-bold text-slate-900 mb-2 group-hover:text-primary transition line-clamp-2">
              <a href="{{ route('marketing.blogs.show', $blog) }}">
                {{ $blog->title }}
              </a>
            </h3>

            <p class="text-slate-600 text-sm mb-4 line-clamp-3">
              {{ $blog->excerpt }}
            </p>

            <a 
              href="{{ route('marketing.blogs.show', $blog) }}" 
              class="inline-flex items-center gap-2 text-sm font-semibold text-primary hover:gap-3 transition"
            >
              Read More
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
              </svg>
            </a>
          </div>
        </article>
      @empty
        <div class="col-span-full text-center py-12">
          <p class="text-slate-600">No blog posts yet. Check back soon!</p>
        </div>
      @endforelse
    </div>

    @if ($blogs->hasPages())
      <div class="mt-12 flex justify-center">
        {{ $blogs->links() }}
      </div>
    @endif
  </div>
</section>
@endsection
