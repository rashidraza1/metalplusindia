@extends('layouts.app')

@section('seo')
  @include('components.seo', [
    'title' => ($page->meta_title ?: $page->title) . ' | ' . setting('site_name', 'Metal Plus India'),
    'description' => $page->meta_description ?: setting('default_meta_description'),
  ])
@endsection

@section('content')

  @php
    $currentLocale = current_locale();
  @endphp

  <!-- ==========================================
       BREADCRUMB STRIP
       ========================================== -->
  <div class="bg-slate-900 border-b border-slate-800 text-xs py-3 px-4 sm:px-6">
    <div class="max-w-7xl mx-auto flex items-center flex-wrap gap-2 text-slate-400">
      <a href="{{ route('home', ['locale' => $currentLocale]) }}" class="hover:text-teal-400 transition flex items-center gap-1.5">
        <i class="fa-solid fa-house text-[10px]"></i>
        <span>{{ ui_trans('nav_home', 'Home') }}</span>
      </a>
      <i class="fa-solid fa-chevron-right text-[9px] text-slate-600"></i>
      <span class="text-teal-400 font-semibold">{{ $page->title }}</span>
    </div>
  </div>

  <!-- ==========================================
       HEADER BANNER
       ========================================== -->
  <section class="py-14 sm:py-16 bg-gradient-to-b from-slate-900 via-slate-950 to-slate-950 border-b border-slate-800">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 text-center">
      <h1 class="text-3xl sm:text-4xl font-black text-white tracking-tight mb-3">
        {{ $page->title }}
      </h1>
      <span class="text-xs font-mono text-slate-400">
        {{ setting('site_name', 'Metal Plus India') }} &bull; Last Updated: {{ $page->updated_at ? $page->updated_at->format('M d, Y') : date('M d, Y') }}
      </span>
    </div>
  </section>

  <!-- ==========================================
       CONTENT ARTICLE
       ========================================== -->
  <section class="py-16 bg-slate-950 min-h-[60vh]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6">
      <article class="prose prose-invert prose-teal max-w-none text-slate-300 leading-relaxed text-sm sm:text-base space-y-6">
        @if(!empty($page->content))
          {!! $page->content !!}
        @else
          <div class="p-8 rounded-2xl bg-slate-900 border border-slate-800 text-center text-slate-400">
            <p>Content for this page is being updated by the administration team.</p>
          </div>
        @endif
      </article>
    </div>
  </section>

@endsection
