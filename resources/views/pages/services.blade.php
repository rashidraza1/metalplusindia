@extends('layouts.app')

@section('seo')
  @include('components.seo', [
    'title' => ui_trans('services_heading', 'Engineering & Fabrication Services') . ' | ' . setting('site_name', 'Metal Plus India'),
    'description' => ui_trans('services_subheading', 'Explore our comprehensive range of ISO 9001:2015 certified industrial manufacturing and engineering solutions.'),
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
      <span class="text-teal-400 font-semibold">{{ ui_trans('nav_services', 'Services') }}</span>
    </div>
  </div>

  <!-- ==========================================
       PAGE HEADER BANNER
       ========================================== -->
  <section class="py-14 sm:py-20 bg-gradient-to-b from-slate-900 via-slate-950 to-slate-950 border-b border-slate-800 relative overflow-hidden">
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-teal-900/15 via-transparent to-transparent pointer-events-none"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 relative z-10 text-center">
      <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-mono font-bold tracking-wider uppercase bg-teal-950/80 text-teal-300 border border-teal-500/30 mb-4">
        <i class="fa-solid fa-layer-group"></i>
        <span>{{ ui_trans('catalog_badge', '1,200+ Standard & Custom Products') }}</span>
      </div>
      <h1 class="text-3xl sm:text-5xl font-black text-white tracking-tight mb-4">
        {{ ui_trans('services_heading', 'Industrial Fabrication & Engineering Services') }}
      </h1>
      <p class="text-slate-300 max-w-2xl mx-auto text-sm sm:text-base leading-relaxed">
        {{ ui_trans('services_subheading', 'Engineered to stringent international standards (IS, NFPA, ASTM, BS). High-tolerance fabrication, fire security, motorized access, and pressure vessels.') }}
      </p>
    </div>
  </section>

  <!-- ==========================================
       FILTER TABS & SERVICES GRID
       ========================================== -->
  <section class="py-16 sm:py-20 bg-slate-950 min-h-[60vh]" id="serviceCatalog">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">

      <!-- Category Filter Tabs -->
      <div class="flex flex-wrap items-center justify-center gap-2 sm:gap-3 mb-12">
        <a href="{{ route('services.index', ['locale' => $currentLocale]) }}" 
           class="px-4 py-2 sm:px-5 sm:py-2.5 rounded-xl text-xs font-bold transition flex items-center gap-2 border {{ $selectedCategorySlug === 'all' ? 'bg-gradient-to-r from-teal-500 to-amber-500 text-slate-950 border-teal-400 shadow-lg shadow-teal-900/30 font-black' : 'bg-slate-900 text-slate-300 border-slate-800 hover:border-teal-500/40 hover:text-white' }}">
          <i class="fa-solid fa-shapes"></i>
          <span>{{ ui_trans('tab_all', 'All Divisions') }}</span>
          <span class="px-2 py-0.5 rounded-full text-[10px] {{ $selectedCategorySlug === 'all' ? 'bg-slate-950 text-teal-300' : 'bg-slate-800 text-slate-400' }}">
            {{ $categories->sum('services_count') }}
          </span>
        </a>

        @foreach($categories as $cat)
          <a href="{{ route('services.index', ['locale' => $currentLocale, 'category' => $cat->slug]) }}" 
             class="px-4 py-2 sm:px-5 sm:py-2.5 rounded-xl text-xs font-bold transition flex items-center gap-2 border {{ $selectedCategorySlug === $cat->slug ? 'bg-gradient-to-r from-teal-500 to-amber-500 text-slate-950 border-teal-400 shadow-lg font-black' : 'bg-slate-900 text-slate-300 border-slate-800 hover:border-teal-500/40 hover:text-white' }}">
            <i class="{{ $cat->icon ?? 'fa-solid fa-cube' }} text-teal-400"></i>
            <span>{{ $cat->name }}</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] {{ $selectedCategorySlug === $cat->slug ? 'bg-slate-950 text-teal-300' : 'bg-slate-800 text-slate-400' }}">
              {{ $cat->services_count }}
            </span>
          </a>
        @endforeach
      </div>

      <!-- Services Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
        @forelse($services as $svc)
          @php
            $catSlug = $svc->category ? $svc->category->slug : 'all';
            $detailUrl = route('services.show', ['locale' => $currentLocale, 'category' => $catSlug, 'service' => $svc->slug]);
          @endphp

          <div class="group bg-slate-900/80 rounded-2xl border border-slate-800 hover:border-teal-500/50 transition-all duration-300 hover:shadow-2xl hover:shadow-teal-950/40 flex flex-col overflow-hidden">
            
            <!-- Service Image / Thumbnail -->
            <div class="relative h-52 overflow-hidden bg-slate-950">
              <img src="{{ media_url($svc->image, 'images/fire-hydrant.png') }}" 
                   onerror="this.src='{{ asset('images/fire-hydrant.png') }}'"
                   alt="{{ $svc->title }}" 
                   loading="lazy"
                   class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500">
              <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/30 to-transparent"></div>
              
              <!-- Category Badge -->
              <div class="absolute top-3 left-3">
                <span class="px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider text-white shadow-md flex items-center gap-1.5 {{ $svc->badge_color }}">
                  <i class="{{ $svc->icon }}"></i> {{ $svc->category ? $svc->category->name : 'Engineering' }}
                </span>
              </div>

              <!-- ISO Indicator -->
              <div class="absolute top-3 right-3">
                <span class="px-2 py-0.5 rounded bg-slate-950/80 text-[10px] font-mono text-teal-300 border border-slate-700 backdrop-blur">
                  ISO Certified
                </span>
              </div>
            </div>

            <!-- Card Content Body -->
            <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
              <div>
                <h3 class="text-lg font-bold text-white group-hover:text-teal-400 transition-colors line-clamp-1 mb-2">
                  <a href="{{ $detailUrl }}">{{ $svc->title }}</a>
                </h3>
                <p class="text-xs text-slate-400 line-clamp-3 leading-relaxed">
                  {{ $svc->subtitle ?? $svc->card_description }}
                </p>
              </div>

              <!-- Action Links -->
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

    </div>
  </section>

  <!-- ==========================================
       BOTTOM CTA BANNER
       ========================================== -->
  <section class="py-14 bg-gradient-to-r from-teal-950 via-slate-900 to-amber-950 border-t border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-col md:flex-row items-center justify-between gap-6">
      <div class="space-y-2 text-center md:text-left">
        <h3 class="text-2xl font-black text-white">
          {{ ui_trans('cta_custom_heading', 'Need Custom Specifications or Engineering Drawings?') }}
        </h3>
        <p class="text-sm text-slate-300">
          {{ ui_trans('cta_custom_sub', 'Upload CAD, STEP, DXF, or PDF drawings for precision pricing within 24 hours.') }}
        </p>
      </div>

      <div class="flex flex-wrap items-center gap-3">
        <button onclick="openRfqModal('Custom Engineered Inquiry')" class="px-6 py-3 bg-gradient-to-r from-teal-500 to-amber-500 text-slate-950 font-black rounded-xl text-xs uppercase tracking-wider hover:opacity-95 shadow-xl flex items-center gap-2">
          <i class="fa-solid fa-paper-plane"></i>
          <span>{{ ui_trans('btn_request_quote', 'Request Custom Proposal') }}</span>
        </button>

        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', setting('whatsapp_number', '+919302455550')) }}?text=Hello%20Metal%20Plus%20India,%20I%20have%20an%20engineering%20requirement." 
           target="_blank" rel="noopener noreferrer" 
           class="px-5 py-3 bg-emerald-600 hover:bg-emerald-500 text-white font-bold rounded-xl text-xs uppercase tracking-wider transition shadow-lg flex items-center gap-2">
          <i class="fa-brands fa-whatsapp text-sm"></i>
          <span>{{ ui_trans('btn_whatsapp', 'WhatsApp Us') }}</span>
        </a>
      </div>
    </div>
  </section>

@endsection
