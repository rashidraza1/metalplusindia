@extends('layouts.app')

@section('seo')
  @include('components.seo', [
    'title' => ui_trans('nav_clients', 'Our Clients & Partners') . ' | ' . setting('site_name', 'Metal Plus India'),
    'description' => 'Discover the premier manufacturing, infrastructure, and engineering enterprises that trust Metal Plus India for precision fabrication and safety systems.',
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
      <span class="text-teal-400 font-semibold">{{ ui_trans('nav_clients', 'Clients') }}</span>
    </div>
  </div>

  <!-- ==========================================
       HERO BANNER
       ========================================== -->
  <section class="py-14 sm:py-20 bg-gradient-to-b from-slate-900 via-slate-950 to-slate-950 border-b border-slate-800 relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 text-center">
      <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-mono font-bold tracking-wider uppercase bg-teal-950/80 text-teal-300 border border-teal-500/30 mb-4">
        <i class="fa-solid fa-handshake"></i>
        <span>Industrial Partnerships</span>
      </div>
      <h1 class="text-3xl sm:text-5xl font-black text-white tracking-tight mb-4">
        Trusted by Leading Enterprises
      </h1>
      <p class="text-slate-300 max-w-2xl mx-auto text-sm sm:text-base leading-relaxed">
        Powering major industrial corridors, chemical complexes, automotive plants, and commercial developments with uncompromised engineering integrity.
      </p>
    </div>
  </section>

  <!-- ==========================================
       CLIENTS GRID & SECTOR PROFILE
       ========================================== -->
  <section class="py-16 sm:py-20 bg-slate-950 min-h-[50vh]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">

      <!-- Logo Cards -->
      <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6 sm:gap-8 mb-16">
        @forelse($clients as $client)
          <div class="p-8 rounded-2xl bg-slate-900/80 border border-slate-800 hover:border-teal-500/40 transition duration-300 flex flex-col items-center justify-center text-center group shadow-lg hover:shadow-2xl hover:shadow-teal-950/30">
            <div class="h-20 flex items-center justify-center w-full mb-4">
              @if(!empty($client->logo))
                <img src="{{ media_url($client->logo, 'images/logo/logo-1.png') }}" 
                     onerror="this.src='{{ asset('images/logo/logo-1.png') }}'"
                     alt="{{ $client->name }}" 
                     class="max-h-16 max-w-[160px] object-contain filter grayscale group-hover:grayscale-0 transition duration-300">
              @else
                <div class="w-14 h-14 rounded-full bg-slate-800 text-teal-400 flex items-center justify-center text-xl font-bold">
                  {{ substr($client->name, 0, 1) }}
                </div>
              @endif
            </div>

            <h3 class="text-sm font-bold text-white group-hover:text-teal-400 transition mb-1">{{ $client->name }}</h3>
            <span class="text-xs text-slate-400 font-mono">
              @if(!empty($client->website))
                <a href="{{ $client->website }}" target="_blank" rel="noopener noreferrer" class="hover:text-teal-300 underline underline-offset-2">Verified Partner</a>
              @else
                Enterprise Client
              @endif
            </span>
          </div>
        @empty
          <div class="col-span-full py-16 text-center text-slate-500">
            <p>Client records will appear here.</p>
          </div>
        @endforelse
      </div>

      <!-- Key Industries Served -->
      <div class="mt-12 p-8 rounded-2xl bg-gradient-to-r from-slate-900 via-slate-900/80 to-slate-950 border border-slate-800">
        <h3 class="text-base font-bold text-white mb-6 text-center">
          Industries Served Nationwide & Overseas
        </h3>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-6 text-center">
          <div class="p-4 rounded-xl bg-slate-950/60 border border-slate-800/80">
            <div class="w-10 h-10 rounded-lg bg-teal-500/10 text-teal-400 flex items-center justify-center mx-auto mb-3">
              <i class="fa-solid fa-car"></i>
            </div>
            <h4 class="text-xs font-bold text-white">Automotive & Heavy EV</h4>
          </div>

          <div class="p-4 rounded-xl bg-slate-950/60 border border-slate-800/80">
            <div class="w-10 h-10 rounded-lg bg-amber-500/10 text-amber-400 flex items-center justify-center mx-auto mb-3">
              <i class="fa-solid fa-flask"></i>
            </div>
            <h4 class="text-xs font-bold text-white">Chemical & Pharma</h4>
          </div>

          <div class="p-4 rounded-xl bg-slate-950/60 border border-slate-800/80">
            <div class="w-10 h-10 rounded-lg bg-teal-500/10 text-teal-400 flex items-center justify-center mx-auto mb-3">
              <i class="fa-solid fa-building-wheat"></i>
            </div>
            <h4 class="text-xs font-bold text-white">Food & Agro Processing</h4>
          </div>

          <div class="p-4 rounded-xl bg-slate-950/60 border border-slate-800/80">
            <div class="w-10 h-10 rounded-lg bg-amber-500/10 text-amber-400 flex items-center justify-center mx-auto mb-3">
              <i class="fa-solid fa-warehouse"></i>
            </div>
            <h4 class="text-xs font-bold text-white">Warehousing & Logistics</h4>
          </div>
        </div>
      </div>

    </div>
  </section>

@endsection
