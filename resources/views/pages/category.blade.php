@extends('layouts.app')

@section('seo')
  @include('components.seo', [
    'title' => $categoryModel->name . ' | ' . setting('site_name', 'Metal Plus India'),
    'description' => $categoryModel->description ?? ('Industrial engineering and fabrication services under ' . $categoryModel->name),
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
      <a href="{{ route('services.index', ['locale' => $currentLocale]) }}" class="hover:text-teal-400 transition">
        {{ ui_trans('nav_services', 'Services') }}
      </a>
      <i class="fa-solid fa-chevron-right text-[9px] text-slate-600"></i>
      <span class="text-teal-400 font-semibold">{{ $categoryModel->name }}</span>
    </div>
  </div>

  <!-- ==========================================
       CATEGORY HEADER
       ========================================== -->
  <section class="py-14 sm:py-20 bg-gradient-to-b from-slate-900 via-slate-950 to-slate-950 border-b border-slate-800 relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 text-center">
      <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-mono font-bold tracking-wider uppercase bg-teal-950/80 text-teal-300 border border-teal-500/30 mb-4">
        <i class="{{ $categoryModel->icon ?? 'fa-solid fa-layer-group' }}"></i>
        <span>{{ ui_trans('division_title', 'Engineering Division') }}</span>
      </div>
      <h1 class="text-3xl sm:text-5xl font-black text-white tracking-tight mb-4">
        {{ $categoryModel->name }}
      </h1>
      @if($categoryModel->description)
        <p class="text-slate-300 max-w-2xl mx-auto text-sm sm:text-base leading-relaxed">
          {{ $categoryModel->description }}
        </p>
      @endif
    </div>
  </section>

  <!-- ==========================================
       CATEGORY SERVICES GRID
       ========================================== -->
  <section class="py-16 bg-slate-950 min-h-[50vh]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
        @forelse($services as $svc)
          @php
            $detailUrl = route('services.show', ['locale' => $currentLocale, 'category' => $categoryModel->slug, 'service' => $svc->slug]);
          @endphp

          <div class="group bg-slate-900/80 rounded-2xl border border-slate-800 hover:border-teal-500/50 transition-all duration-300 hover:shadow-2xl hover:shadow-teal-950/40 flex flex-col overflow-hidden">
            
            <div class="relative h-52 overflow-hidden bg-slate-950">
              <img src="{{ media_url($svc->image, 'images/fire-hydrant.png') }}" 
                   onerror="this.src='{{ asset('images/fire-hydrant.png') }}'"
                   alt="{{ $svc->title }}" 
                   loading="lazy"
                   class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500">
              <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/30 to-transparent"></div>
              
              <div class="absolute top-3 left-3">
                <span class="px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider text-white shadow-md flex items-center gap-1.5 {{ $svc->badge_color }}">
                  <i class="{{ $svc->icon }}"></i> {{ $categoryModel->name }}
                </span>
              </div>

              <div class="absolute top-3 right-3">
                <span class="px-2 py-0.5 rounded bg-slate-950/80 text-[10px] font-mono text-teal-300 border border-slate-700 backdrop-blur">
                  ISO Certified
                </span>
              </div>
            </div>

            <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
              <div>
                <h3 class="text-lg font-bold text-white group-hover:text-teal-400 transition-colors line-clamp-1 mb-2">
                  <a href="{{ $detailUrl }}">{{ $svc->title }}</a>
                </h3>
                <p class="text-xs text-slate-400 line-clamp-3 leading-relaxed">
                  {{ $svc->subtitle ?? $svc->card_description }}
                </p>
              </div>

              <div class="pt-4 border-t border-slate-800/80 flex items-center justify-between gap-2">
                <a href="{{ $detailUrl }}" class="text-xs font-bold text-teal-400 hover:text-teal-300 flex items-center gap-1.5 group/link">
                  <span>{{ ui_trans('btn_read_more', 'Read Specs') }}</span>
                  <i class="fa-solid fa-arrow-right text-[10px] transform group-hover/link:translate-x-1 transition-transform"></i>
                </a>

                <button onclick="openRfqModal('{{ addslashes($svc->rfq_name ?? $svc->title) }}')" class="px-3 py-1.5 rounded-lg text-xs font-bold bg-amber-500/15 text-amber-300 hover:bg-amber-500 hover:text-slate-950 border border-amber-500/30 transition-all flex items-center gap-1">
                  <i class="fa-solid fa-file-invoice text-[10px]"></i>
                  <span>{{ ui_trans('btn_quick_rfq', 'Quick RFQ') }}</span>
                </button>
              </div>
            </div>

          </div>
        @empty
          <div class="col-span-full py-16 text-center text-slate-500">
            <i class="fa-solid fa-inbox text-4xl mb-3 block"></i>
            <p>{{ ui_trans('no_services_found', 'No services found under this division.') }}</p>
          </div>
        @endforelse
      </div>

      <!-- Other Categories Quick Links -->
      <div class="mt-16 pt-10 border-t border-slate-800">
        <h4 class="text-sm font-bold uppercase tracking-wider text-slate-400 mb-6 text-center">
          {{ ui_trans('other_divisions', 'Other Engineering Divisions') }}
        </h4>
        <div class="flex flex-wrap items-center justify-center gap-3">
          @foreach($categories->where('id', '!=', $categoryModel->id) as $otherCat)
            <a href="{{ route('services.category', ['locale' => $currentLocale, 'category' => $otherCat->slug]) }}" 
               class="px-4 py-2 bg-slate-900 border border-slate-800 rounded-xl text-xs text-slate-300 hover:text-white hover:border-teal-500/40 transition flex items-center gap-2">
              <i class="{{ $otherCat->icon ?? 'fa-solid fa-cube' }} text-teal-400"></i>
              <span>{{ $otherCat->name }}</span>
            </a>
          @endforeach
        </div>
      </div>

    </div>
  </section>

@endsection
