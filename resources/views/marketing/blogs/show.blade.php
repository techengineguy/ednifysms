@extends('layouts.marketing')

@section('title', $blog->title . ' – Ednify SMS Blog')

@section('content')
<section class="hero-bg py-24 pt-28">
  <div class="hero-grid"></div>
  <div class="glow w-72 h-72 top-0 right-0 opacity-20 bg-primary"></div>
  <div class="relative max-w-3xl mx-auto px-6 text-center">
    <div class="inline-flex items-center gap-2 badge px-3 py-1 rounded-full text-xs font-semibold mb-5">
      {{ $blog->published_at->format('M d, Y') }}
    </div>
    <h1 class="text-5xl lg:text-6xl font-black text-white mb-4">{{ $blog->title }}</h1>
    <p class="text-slate-300 text-lg">By <span class="font-semibold">{{ $blog->author }}</span></p>
  </div>
</section>

@if ($blog->image)
  <section class="bg-slate-100 py-12">
    <div class="max-w-4xl mx-auto px-6">
      <img 
        src="{{ $blog->image }}" 
        alt="{{ $blog->title }}" 
        class="w-full rounded-2xl shadow-lg object-cover max-h-96"
      />
    </div>
  </section>
@endif

<section class="py-24 bg-white">
  <div class="max-w-3xl mx-auto px-6">
    <article class="prose prose-lg max-w-none">
      {!! nl2br(e($blog->content)) !!}
    </article>

    <div class="mt-12 pt-8 border-t border-slate-200">
      <div class="flex items-center gap-4 mb-8">
        <div class="w-16 h-16 rounded-full bg-gradient-to-br from-primary to-primary/50 flex items-center justify-center text-white font-bold text-xl">
          {{ substr($blog->author, 0, 1) }}
        </div>
        <div>
          <p class="font-bold text-slate-900">{{ $blog->author }}</p>
          <p class="text-sm text-slate-600">Ednify SMS Team</p>
        </div>
      </div>
    </div>

    <div class="mt-12 pt-8 border-t border-slate-200">
      <div class="flex gap-4">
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
  </div>
</section>
@endsection
