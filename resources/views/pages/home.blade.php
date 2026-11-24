@extends('layouts.app')

@section('seo')
  @include('components.seo', [
    'title' => setting('site_name', 'Metal Plus India') . ' | Precision Metal Manufacturing',
    'description' => setting('default_meta_description'),
  ])
@endsection

@section('content')

  @php
    $currentLocale = current_locale();
  @endphp

  <!-- ===================================================================
       HERO SECTION (ACTIVE MOTION VIDEO BACKGROUND)
       =================================================================== -->
  <section id="home"
    class="relative bg-slate-950 text-white h-[calc(100vh-var(--header-height,111px))] max-h-[calc(100vh-var(--header-height,111px))] overflow-hidden flex items-center">

    <!-- Motion Video Background (Local Public Video) -->
    <div class="hero-video-wrap">
      <video id="bgMotionVideo" autoplay muted loop playsinline preload="auto"
             poster="{{ media_url($hero->video_poster ?? 'images/fire-hydrant.png') }}">
        <source src="{{ media_url($hero->video_file ?? 'video/RR-PLAST-FRONT-PAGE-SLIDE-DESKTOP.mp4') }}" type="video/mp4">
        Your browser does not support the video tag.
      </video>
    </div>

    <!-- Clean, Transparent Overlay for Crystal-Clear Video Visibility -->
    <div class="absolute inset-0 bg-slate-950/20 z-10 pointer-events-none"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/40 via-transparent to-slate-950/20 z-10 pointer-events-none"></div>

    <!-- Hero Content Overlay (Hidden by default matching reference for maximum video impact) -->
    <div class="max-w-7xl mx-auto px-4 py-20 relative z-20 w-full flex justify-end items-center pointer-events-none">
    </div>
  </section>

  <!-- ===================================================================
       METRIC COUNTERS: EXPANDED INDUSTRIAL SHOWCASE
       =================================================================== -->
  <section
    class="py-16 bg-gradient-to-b from-slate-900 via-slate-950 to-slate-900 text-white relative z-20 overflow-hidden border-y border-slate-800 shadow-2xl">
    <!-- Ambient Glow Orbs -->
    <div class="absolute -top-24 left-1/4 w-96 h-96 bg-teal-500/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-24 right-1/4 w-96 h-96 bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>
    <!-- Industrial Dot Matrix Pattern -->
    <div
      class="absolute inset-0 bg-[radial-gradient(#334155_1px,transparent_1px)] [background-size:24px_24px] opacity-40 pointer-events-none">
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 relative z-10">

      <!-- Top Section Kicker -->
      <div class="text-center max-w-2xl mx-auto mb-10">
        <div
          class="inline-flex items-center gap-2 bg-slate-800/80 border border-teal-500/30 px-4 py-1.5 rounded-full text-teal-300 text-[11px] font-extrabold uppercase tracking-widest shadow-inner">
          <span class="w-2 h-2 rounded-full bg-teal-400 animate-ping"></span>
          <span>PROVEN INDUSTRIAL BENCHMARKS & VERIFIED TRACK RECORD</span>
        </div>
      </div>

      <!-- 4 High-Impact Metric Cards Grid -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

        @php
          $statStyles = [
            0 => ['border' => 'hover:border-amber-400/60', 'line' => 'from-amber-500 to-amber-300', 'iconBg' => 'bg-amber-500/10 border-amber-500/30 text-amber-400', 'badge' => 'text-amber-300/80 bg-amber-950/60 border-amber-500/30', 'textGrad' => 'from-amber-300 via-amber-400 to-yellow-500', 'hoverText' => 'group-hover:text-amber-300', 'footerIcon' => 'text-amber-300', 'footerText' => 'Central Indore HQ', 'est' => 'EST. 1999', 'icon' => 'fa-solid fa-award'],
            1 => ['border' => 'hover:border-teal-400/60', 'line' => 'from-teal-500 to-teal-300', 'iconBg' => 'bg-teal-500/10 border-teal-500/30 text-teal-400', 'badge' => 'text-teal-300/80 bg-teal-950/60 border-teal-500/30', 'textGrad' => 'from-teal-300 via-teal-400 to-emerald-400', 'hoverText' => 'group-hover:text-teal-300', 'footerIcon' => 'text-teal-300', 'footerText' => 'Custom Profiles', 'est' => 'CNC TOOLING', 'icon' => 'fa-solid fa-boxes-stacked'],
            2 => ['border' => 'hover:border-red-400/60', 'line' => 'from-red-500 to-amber-400', 'iconBg' => 'bg-red-500/10 border-red-500/30 text-red-400', 'badge' => 'text-red-300/80 bg-red-950/60 border-red-500/30', 'textGrad' => 'from-red-400 via-amber-300 to-yellow-400', 'hoverText' => 'group-hover:text-red-300', 'footerIcon' => 'text-red-300', 'footerText' => 'Zero-Defect Policy', 'est' => 'CBRI / NABL', 'icon' => 'fa-solid fa-shield-halved'],
            3 => ['border' => 'hover:border-cyan-400/60', 'line' => 'from-cyan-500 to-teal-300', 'iconBg' => 'bg-cyan-500/10 border-cyan-500/30 text-cyan-400', 'badge' => 'text-cyan-300/80 bg-cyan-950/60 border-cyan-500/30', 'textGrad' => 'from-cyan-300 via-teal-300 to-blue-400', 'hoverText' => 'group-hover:text-cyan-300', 'footerIcon' => 'text-cyan-300', 'footerText' => 'Turnkey Logistics', 'est' => 'WORLDWIDE', 'icon' => 'fa-solid fa-earth-americas'],
          ];
        @endphp

        @foreach($stats as $idx => $st)
          @php
            $style = $statStyles[$idx % 4];
          @endphp
          <div
            class="group bg-slate-900/85 hover:bg-slate-900 border border-slate-800 {{ $style['border'] }} rounded-3xl p-7 shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 flex flex-col justify-between relative overflow-hidden">
            <div
              class="h-1 w-full bg-gradient-to-r {{ $style['line'] }} absolute top-0 left-0 opacity-80 group-hover:opacity-100 transition-opacity">
            </div>

            <div>
              <div class="flex items-center justify-between mb-4">
                <div
                  class="w-12 h-12 rounded-2xl {{ $style['iconBg'] }} border flex items-center justify-center text-xl group-hover:scale-110 transition-transform">
                  <i class="{{ $st->icon ?? $style['icon'] }}"></i>
                </div>
                <span
                  class="text-[10px] font-mono font-bold uppercase tracking-wider {{ $style['badge'] }} border px-2 py-0.5 rounded-full">
                  {{ $st->badge ?? ($idx === 0 ? 'Since 1999' : ($idx === 1 ? '10 Divisions' : ($idx === 2 ? 'ISO 9001:2015' : 'Pan-India & Global'))) }}
                </span>
              </div>

              <div
                class="text-4xl sm:text-5xl lg:text-6xl font-black text-transparent bg-clip-text bg-gradient-to-r {{ $style['textGrad'] }} tracking-tight leading-none mb-2">
                {{ $st->value }}
              </div>

              <h3 id="stat-{{ $idx + 1 }}"
                class="text-base font-extrabold text-white {{ $style['hoverText'] }} transition-colors tracking-tight uppercase">
                {{ $st->label }}
              </h3>

              <p class="text-xs text-slate-400 mt-2.5 leading-relaxed font-normal">
                {{ $st->sublabel ?? 'Over two decades of precision metal engineering and certified life-safety manufacturing across India.' }}
              </p>
            </div>

            <div
              class="mt-5 pt-4 border-t border-slate-800/80 flex items-center justify-between text-[11px] text-slate-400">
              <span class="inline-flex items-center gap-1.5 {{ $style['footerIcon'] }} font-semibold">
                <i class="fa-solid fa-circle-check text-[10px]"></i> {{ $style['footerText'] }}
              </span>
              <span class="font-mono text-[10px] text-slate-500">{{ $style['est'] }}</span>
            </div>
          </div>
        @endforeach

      </div>

    </div>
  </section>

  <!-- ===================================================================
       OUR SERVICES SECTION (Reference: https://metalplusindia.com/)
       =================================================================== -->
  <section id="services"
    class="py-24 bg-gradient-to-b from-slate-100/90 via-slate-50 to-white relative overflow-hidden scroll-mt-16">
    <div id="products"></div> <!-- Anchor link alias for navigation compatibility -->

    <!-- Ambient Glowing Background Elements -->
    <div class="absolute -top-36 -left-36 w-96 h-96 bg-teal-500/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute top-1/3 -right-36 w-96 h-96 bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>
    <div
      class="absolute -bottom-36 left-1/3 w-[500px] h-[500px] bg-teal-600/5 rounded-full blur-3xl pointer-events-none">
    </div>
    <!-- Subtle Industrial Dot Matrix -->
    <div
      class="absolute inset-0 bg-[radial-gradient(#94a3b8_1px,transparent_1px)] [background-size:28px_28px] opacity-25 pointer-events-none">
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 relative z-10">

      <!-- Section Header -->
      <div class="text-center max-w-4xl mx-auto mb-14">
        <!-- Top Authority Badge -->
        <div
          class="inline-flex flex-wrap items-center justify-center gap-2 bg-white/95 border border-teal-600/40 text-teal-950 text-xs font-black px-5 py-2 rounded-full uppercase tracking-wider shadow-sm backdrop-blur-sm mb-5">
          <span class="w-2.5 h-2.5 rounded-full bg-teal-500 animate-ping"></span>
          <span>PREMIER DESTINATION FOR ADVANCED METAL FABRICATION, FIRE PROTECTION & INDUSTRIAL AUTOMATION</span>
        </div>

        <!-- Main Heading -->
        <h2 id="sec-title"
          class="text-3xl sm:text-5xl lg:text-6xl font-black text-slate-950 tracking-tight leading-tight">
          Specialized Industrial <span
            class="text-transparent bg-clip-text bg-gradient-to-r from-teal-700 via-teal-600 to-amber-600">Services &
            Turnkey Solutions</span>
        </h2>

        <!-- Official Domain Reference Strip -->
        <div
          class="mt-5 inline-flex flex-wrap items-center justify-center gap-4 bg-slate-100/80 border border-slate-200/90 px-5 py-2.5 rounded-2xl text-xs text-slate-600 shadow-2xs">
          <div class="flex items-center gap-1.5 font-medium">
            <span class="text-slate-400">Official Portal:</span>
            <a href="https://metalplusindia.com/" target="_blank" rel="noopener noreferrer"
              class="text-teal-700 font-extrabold hover:text-amber-600 hover:underline inline-flex items-center gap-1 transition">
              <span>metalplusindia.com</span> <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
            </a>
          </div>
          <span class="hidden sm:inline text-slate-300">|</span>
          <div class="flex items-center gap-1.5">
            <i class="fa-solid fa-location-dot text-teal-600"></i>
            <span>{{ setting('office_location', 'Indore, Madhya Pradesh, India') }}</span>
          </div>
          <span class="hidden sm:inline text-slate-300">|</span>
          <div class="flex items-center gap-1.5">
            <i class="fa-solid fa-phone text-amber-500"></i>
            <a href="tel:{{ preg_replace('/[^0-9+]/', '', setting('phone', '+919302455550')) }}" class="font-bold hover:text-teal-700 transition">
              {{ setting('phone', '+91 93024 55550') }}
            </a>
          </div>
        </div>
      </div>

      <!-- 4-Pillar Capability Highlight Ribbon -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-14">
        <div
          class="bg-white/90 backdrop-blur-sm p-4 rounded-2xl border border-slate-200/80 shadow-[0_4px_20px_rgba(0,0,0,0.03)] hover:border-teal-500/50 hover:shadow-md transition group">
          <div class="flex items-center gap-3.5">
            <div
              class="w-10 h-10 rounded-xl bg-teal-50 text-teal-700 border border-teal-200/60 flex items-center justify-center text-lg group-hover:scale-110 transition-transform">
              <i class="fa-solid fa-gears"></i>
            </div>
            <div>
              <div class="text-xs font-black text-slate-900 group-hover:text-teal-700 transition-colors">CNC Stamping & Forming</div>
              <div class="text-[11px] text-slate-500 mt-0.5">Heavy gauge sheet profiling</div>
            </div>
          </div>
        </div>

        <div
          class="bg-white/90 backdrop-blur-sm p-4 rounded-2xl border border-slate-200/80 shadow-[0_4px_20px_rgba(0,0,0,0.03)] hover:border-teal-500/50 hover:shadow-md transition group">
          <div class="flex items-center gap-3.5">
            <div
              class="w-10 h-10 rounded-xl bg-red-50 text-red-600 border border-red-200/60 flex items-center justify-center text-lg group-hover:scale-110 transition-transform">
              <i class="fa-solid fa-fire-extinguisher"></i>
            </div>
            <div>
              <div class="text-xs font-black text-slate-900 group-hover:text-red-600 transition-colors">Up to 240 Mins Fire Rated</div>
              <div class="text-[11px] text-slate-500 mt-0.5">Certified life-safety barrier doors</div>
            </div>
          </div>
        </div>

        <div
          class="bg-white/90 backdrop-blur-sm p-4 rounded-2xl border border-slate-200/80 shadow-[0_4px_20px_rgba(0,0,0,0.03)] hover:border-teal-500/50 hover:shadow-md transition group">
          <div class="flex items-center gap-3.5">
            <div
              class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 border border-amber-200/60 flex items-center justify-center text-lg group-hover:scale-110 transition-transform">
              <i class="fa-solid fa-bolt"></i>
            </div>
            <div>
              <div class="text-xs font-black text-slate-900 group-hover:text-amber-600 transition-colors">Motorized Automation</div>
              <div class="text-[11px] text-slate-500 mt-0.5">High-torque 0.2 m/s smart drives</div>
            </div>
          </div>
        </div>

        <div
          class="bg-white/90 backdrop-blur-sm p-4 rounded-2xl border border-slate-200/80 shadow-[0_4px_20px_rgba(0,0,0,0.03)] hover:border-teal-500/50 hover:shadow-md transition group">
          <div class="flex items-center gap-3.5">
            <div
              class="w-10 h-10 rounded-xl bg-cyan-50 text-cyan-700 border border-cyan-200/60 flex items-center justify-center text-lg group-hover:scale-110 transition-transform">
              <i class="fa-solid fa-database"></i>
            </div>
            <div>
              <div class="text-xs font-black text-slate-900 group-hover:text-cyan-700 transition-colors">ASME & IS Tanks/Piping</div>
              <div class="text-[11px] text-slate-500 mt-0.5">Hydrostatic test certified vessels</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Category Filter Tabs (Sleek Segmented Pill Control) -->
      <div class="flex items-center justify-center mb-12">
        <div
          class="inline-flex flex-wrap items-center justify-center p-1.5 bg-slate-200/90 border border-slate-300 rounded-2xl shadow-inner gap-1.5 backdrop-blur-sm max-w-full">
          
          <button onclick="filterServices('all')" id="filter-btn-all"
            class="service-filter-btn px-4 py-2.5 text-xs font-bold rounded-xl text-slate-700 hover:text-slate-950 hover:bg-white/80 transition flex items-center gap-2">
            <i class="fa-solid fa-shapes text-teal-600"></i> 
            <span>All Divisions</span> 
            <span class="filter-badge bg-slate-300/80 text-slate-800 px-2 py-0.5 rounded-full text-[10px] font-mono">
              {{ $services->count() }}
            </span>
          </button>

          <button onclick="filterServices('fire')" id="filter-btn-fire"
            class="service-filter-btn px-4 py-2.5 text-xs font-extrabold rounded-xl bg-slate-950 text-white shadow-md transition flex items-center gap-2">
            <i class="fa-solid fa-fire-extinguisher text-red-500"></i> 
            <span>Fire Fighting</span> 
            <span class="filter-badge bg-slate-800 text-teal-300 px-2 py-0.5 rounded-full text-[10px] font-mono">
              {{ $services->whereIn('category.slug', ['fire', 'fire-fighting'])->count() }}
            </span>
          </button>

          <button onclick="filterServices('shutters')" id="filter-btn-shutters"
            class="service-filter-btn px-4 py-2.5 text-xs font-bold rounded-xl text-slate-700 hover:text-slate-950 hover:bg-white/80 transition flex items-center gap-2">
            <i class="fa-solid fa-warehouse text-teal-600"></i> 
            <span>Rolling Shutters</span> 
            <span class="filter-badge bg-slate-300/80 text-slate-800 px-2 py-0.5 rounded-full text-[10px] font-mono">
              {{ $services->where('category.slug', 'shutters')->count() }}
            </span>
          </button>

          <button onclick="filterServices('doors')" id="filter-btn-doors"
            class="service-filter-btn px-4 py-2.5 text-xs font-bold rounded-xl text-slate-700 hover:text-slate-950 hover:bg-white/80 transition flex items-center gap-2">
            <i class="fa-solid fa-door-open text-teal-600"></i> 
            <span>Doors</span> 
            <span class="filter-badge bg-slate-300/80 text-slate-800 px-2 py-0.5 rounded-full text-[10px] font-mono">
              {{ $services->where('category.slug', 'doors')->count() }}
            </span>
          </button>

          <button onclick="filterServices('tanks')" id="filter-btn-tanks"
            class="service-filter-btn px-4 py-2.5 text-xs font-bold rounded-xl text-slate-700 hover:text-slate-950 hover:bg-white/80 transition flex items-center gap-2">
            <i class="fa-solid fa-database text-teal-600"></i> 
            <span>Tanks & Piping</span> 
            <span class="filter-badge bg-slate-300/80 text-slate-800 px-2 py-0.5 rounded-full text-[10px] font-mono">
              {{ $services->where('category.slug', 'tanks')->count() }}
            </span>
          </button>

          <button onclick="filterServices('bolts')" id="filter-btn-bolts"
            class="service-filter-btn px-4 py-2.5 text-xs font-bold rounded-xl text-slate-700 hover:text-slate-950 hover:bg-white/80 transition flex items-center gap-2">
            <i class="fa-solid fa-screwdriver-wrench text-amber-600"></i> 
            <span>Foundation Bolts</span> 
            <span class="filter-badge bg-slate-300/80 text-slate-800 px-2 py-0.5 rounded-full text-[10px] font-mono">
              {{ $services->where('category.slug', 'bolts')->count() }}
            </span>
          </button>
        </div>
      </div>

      <!-- Services Grid (Dynamic Services matching exact reference UI) -->
      <div id="services-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        
        @foreach($services as $svc)
          @php
            $catSlug = $svc->category ? $svc->category->slug : 'all';
            // Map categories cleanly for filtering
            $dataCategory = match($catSlug) {
              'fire', 'fire-protection' => 'fire',
              'shutters', 'rolling-shutters' => 'shutters',
              'doors', 'industrial-doors' => 'doors',
              'tanks', 'industrial-tanks' => 'tanks',
              'bolts', 'foundation-bolts' => 'bolts',
              default => $catSlug,
            };

            // Badge & Accent Color classes matching reference
            $accentLine = match($dataCategory) {
              'fire' => 'from-red-600 via-amber-500 to-red-600',
              'shutters' => 'from-teal-600 via-amber-400 to-teal-600',
              'doors' => 'from-teal-600 via-amber-400 to-teal-600',
              'bolts' => 'from-amber-500 via-teal-400 to-amber-500',
              'tanks' => 'from-teal-600 via-cyan-400 to-teal-600',
              default => 'from-teal-600 via-amber-400 to-teal-600',
            };

            $cardHoverBorder = match($dataCategory) {
              'fire' => 'hover:border-red-500/60 hover:shadow-[0_25px_50px_rgba(239,68,68,0.12)]',
              'shutters' => 'hover:border-teal-500/60 hover:shadow-[0_25px_50px_rgba(20,184,166,0.12)]',
              'doors' => 'hover:border-teal-500/60 hover:shadow-[0_25px_50px_rgba(20,184,166,0.12)]',
              'bolts' => 'hover:border-amber-500/60 hover:shadow-[0_25px_50px_rgba(245,158,11,0.12)]',
              'tanks' => 'hover:border-cyan-500/60 hover:shadow-[0_25px_50px_rgba(6,182,212,0.12)]',
              default => 'hover:border-teal-500/60',
            };

            $badgeBg = match($dataCategory) {
              'fire' => 'bg-red-600 text-white',
              'shutters' => 'bg-teal-700 text-white',
              'doors' => 'bg-teal-800 text-white',
              'bolts' => 'bg-amber-600 text-white',
              'tanks' => 'bg-cyan-700 text-white',
              default => 'bg-teal-700 text-white',
            };

            $titleHover = match($dataCategory) {
              'fire' => 'group-hover:text-red-600',
              'bolts' => 'group-hover:text-amber-600',
              'tanks' => 'group-hover:text-cyan-700',
              default => 'group-hover:text-teal-700',
            };

            $detailUrl = route('services.show', [
              'locale' => $currentLocale,
              'category' => $catSlug,
              'service' => $svc->slug,
            ]);
          @endphp

          <div
            class="service-card group bg-white rounded-3xl overflow-hidden border border-slate-200/90 {{ $cardHoverBorder }} shadow-[0_4px_25px_rgba(15,23,42,0.06)] hover:-translate-y-2 transition-all duration-500 flex flex-col relative"
            data-category="{{ $dataCategory }}">
            
            <div class="h-1.5 w-full bg-gradient-to-r {{ $accentLine }} opacity-90"></div>
            
            <div class="h-64 relative overflow-hidden bg-slate-950">
              <img
                src="{{ media_url($svc->image ?? 'images/fire-hydrant.png') }}"
                onerror="this.src='{{ asset('images/fire-hydrant.png') }}'"
                alt="{{ $svc->title }}"
                class="w-full h-full object-cover group-hover:scale-108 transition-transform duration-700 ease-out">

              <div class="absolute top-4 left-4">
                <span
                  class="{{ $badgeBg }} text-[11px] font-extrabold px-3 py-1 rounded-full shadow-lg uppercase tracking-wider flex items-center gap-1.5">
                  <i class="{{ $svc->icon ?? 'fa-solid fa-cube' }}"></i> 
                  <span>{{ $svc->category ? $svc->category->name : 'Fabrication' }}</span>
                </span>
              </div>
            </div>

            <div class="p-7 flex-1 flex flex-col justify-between">
              <div>
                <h3
                  class="text-xl font-black text-slate-950 {{ $titleHover }} transition-colors mt-2 tracking-tight">
                  <a href="{{ $detailUrl }}">{{ $svc->title }}</a>
                </h3>
                <p class="text-slate-600 text-xs sm:text-sm mt-3 leading-relaxed">
                  {{ $svc->subtitle ?? $svc->card_description }}
                </p>
              </div>

              <div class="mt-6 pt-5 border-t border-slate-100 flex items-center justify-between gap-2">
                <a href="{{ $detailUrl }}"
                  class="inline-flex items-center gap-1.5 text-xs font-extrabold text-teal-700 hover:text-amber-600 transition uppercase tracking-wider group-hover:translate-x-1 duration-200">
                  <span>{{ ui_trans('btn_read_more', 'Read More') }}</span> 
                  <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
                <button onclick="openRfqModal('{{ addslashes($svc->rfq_name ?? $svc->title) }}')"
                  class="bg-slate-950 hover:bg-teal-700 text-white font-bold text-xs px-4 py-2 rounded-xl transition duration-200 shadow-sm flex items-center gap-1.5">
                  <span>{{ ui_trans('btn_quick_rfq', 'Quick RFQ') }}</span> 
                  <i class="fa-solid fa-paper-plane text-[10px]"></i>
                </button>
              </div>
            </div>

          </div>
        @endforeach

      </div>

      <!-- High-Impact Engineering Consultation Command Strip -->
      <div
        class="mt-16 bg-gradient-to-r from-[#041122] via-[#091b33] to-[#041122] text-white rounded-3xl p-8 sm:p-12 border border-slate-800 shadow-[0_20px_60px_rgba(0,0,0,0.4)] relative overflow-hidden flex flex-col lg:flex-row items-center justify-between gap-8">
        <div class="absolute -right-20 -bottom-20 w-96 h-96 bg-teal-500/15 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -left-20 -top-20 w-80 h-80 bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="space-y-3 text-center lg:text-left relative z-10 max-w-2xl">
          <div
            class="inline-flex items-center gap-2 bg-amber-400/15 border border-amber-400/30 text-amber-300 text-[11px] font-extrabold px-3 py-1 rounded-full uppercase tracking-wider">
            <i class="fa-solid fa-headset text-amber-400"></i> Direct Engineering Consultation Desk
          </div>
          <h4 class="text-2xl sm:text-4xl font-black text-white tracking-tight leading-snug">
            Need Custom Drawings or Immediate RFQ Estimation?
          </h4>
          <p class="text-xs sm:text-sm text-slate-300 leading-relaxed max-w-xl">
            Our engineering cell in Indore reviews blueprints (.dwg, .step, .pdf) for rolling shutters, certified fire
            doors, pressure vessels, and specialized piping networks with direct factory quotations.
          </p>
        </div>

        <div class="flex flex-wrap items-center justify-center gap-3 relative z-10">
          <button onclick="openRfqModal('Custom Engineering Requirement')"
            class="bg-amber-500 hover:bg-amber-400 text-slate-950 font-black text-xs uppercase px-7 py-4 rounded-xl transition shadow-xl shadow-amber-500/25 flex items-center gap-2 group">
            <span>Request Fast Quote</span> 
            <i class="fa-solid fa-arrow-right group-hover:translate-x-0.5 transition-transform"></i>
          </button>
          <a href="tel:{{ preg_replace('/[^0-9+]/', '', setting('phone', '+919302455550')) }}"
            class="border border-slate-700 bg-slate-800/80 hover:border-teal-400 hover:bg-slate-800 text-white text-xs font-extrabold uppercase px-6 py-4 rounded-xl transition flex items-center gap-2">
            <i class="fa-solid fa-phone text-amber-400"></i> {{ setting('phone', '+91 93024 55550') }}
          </a>
          <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', setting('whatsapp', '+919302455550')) }}?text=Hello%20Metal%20Plus%20India%2C%20I%20am%20interested%20in%20an%20engineering%20quotation."
            target="_blank" rel="noopener noreferrer"
            class="border border-emerald-600/60 bg-emerald-950/60 hover:bg-emerald-900/80 text-emerald-300 text-xs font-extrabold uppercase px-5 py-4 rounded-xl transition flex items-center gap-2">
            <i class="fa-brands fa-whatsapp text-emerald-400 text-base"></i> WhatsApp
          </a>
        </div>
      </div>

    </div>
  </section>

  <!-- ===================================================================
       ABOUT SECTION
       =================================================================== -->
  <section id="about" class="py-20 bg-white border-t border-slate-200">
    <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
      
      <!-- Left Column: Story -->
      <div class="space-y-6">
        <span class="text-teal-700 font-bold uppercase tracking-widest text-xs">About Metal Plus India</span>
        <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900">
          Your Trusted Partner in Engineered Metal Solutions
        </h2>
        <p class="text-slate-600 leading-relaxed text-sm sm:text-base">
          Metal Plus India has built an industrial reputation for manufacturing excellence, integrating advanced CNC
          machinery, specialized stamping presses, and rigorous laboratory quality checks.
        </p>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
          <div class="p-4 bg-slate-50 rounded-lg border-l-4 border-teal-700">
            <h4 class="font-bold text-slate-900 text-sm">Ultra-Tight Tolerances</h4>
            <p class="text-xs text-slate-500 mt-1">Accuracy up to microns with automated CMM verification.</p>
          </div>
          <div class="p-4 bg-slate-50 rounded-lg border-l-4 border-amber-500">
            <h4 class="font-bold text-slate-900 text-sm">In-House Tool Room</h4>
            <p class="text-xs text-slate-500 mt-1">Rapid prototyping, die maintenance, and custom tooling.</p>
          </div>
        </div>
      </div>

      <!-- Right Column: Interactive Proposal Request -->
      <div class="relative bg-slate-900 rounded-2xl p-8 text-white shadow-2xl">
        <h3 class="text-2xl font-bold mb-4">Request a Custom Proposal</h3>
        <p class="text-xs text-slate-300 mb-6">
          Send us your technical drawings (.dwg, .dxf, .step, .pdf) for instant quotation.
        </p>

        @if(session('success'))
          <div class="mb-4 p-3 bg-teal-950 border border-teal-500/60 rounded text-teal-300 text-xs">
            {{ session('success') }}
          </div>
        @endif

        <form action="{{ route('contact.submit', ['locale' => $currentLocale]) }}" method="POST" class="space-y-4">
          @csrf
          <input type="text" name="name" required placeholder="Full Name" value="{{ old('name') }}"
            class="w-full bg-slate-800 border border-slate-700 rounded px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-teal-400">
          <input type="email" name="email" required placeholder="Business Email" value="{{ old('email') }}"
            class="w-full bg-slate-800 border border-slate-700 rounded px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-teal-400">
          <textarea name="message" rows="3" required placeholder="Component Specifications or Requirement Details"
            class="w-full bg-slate-800 border border-slate-700 rounded px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-teal-400">{{ old('message') }}</textarea>
          <button type="submit"
            class="w-full bg-teal-600 hover:bg-teal-700 font-bold py-3 rounded text-xs uppercase tracking-wider transition">
            Send Inquiry
          </button>
        </form>
      </div>

    </div>
  </section>

@endsection

@push('scripts')
  <script>
    // GUARANTEED VIDEO AUTOPLAY LOGIC (Bypasses browser restrictions)
    document.addEventListener('DOMContentLoaded', () => {
      const vid = document.getElementById('bgMotionVideo');
      if (vid) {
        vid.muted = true;
        vid.defaultMuted = true;
        const playPromise = vid.play();
        if (playPromise !== undefined) {
          playPromise.catch(() => {
            document.body.addEventListener('click', () => {
              vid.play();
            }, { once: true });
          });
        }
      }

      // Initial filter apply
      filterServices('fire');
    });

    // INTERACTIVE SERVICES FILTER
    function filterServices(category) {
      const cards = document.querySelectorAll('.service-card');
      const buttons = document.querySelectorAll('.service-filter-btn');

      // Update active filter button styling
      buttons.forEach(btn => {
        btn.classList.remove('bg-slate-950', 'bg-teal-700', 'text-white', 'shadow-md', 'font-extrabold');
        btn.classList.add('text-slate-700', 'font-bold');
        const badge = btn.querySelector('.filter-badge');
        if (badge) {
          badge.classList.remove('bg-slate-800', 'text-teal-300');
          badge.classList.add('bg-slate-300/80', 'text-slate-800');
        }
      });

      const activeBtn = document.getElementById('filter-btn-' + category);
      if (activeBtn) {
        activeBtn.classList.remove('text-slate-700', 'font-bold');
        activeBtn.classList.add('bg-slate-950', 'text-white', 'shadow-md', 'font-extrabold');
        const badge = activeBtn.querySelector('.filter-badge');
        if (badge) {
          badge.classList.remove('bg-slate-300/80', 'text-slate-800');
          badge.classList.add('bg-slate-800', 'text-teal-300');
        }
      }

      // Filter cards smoothly
      cards.forEach(card => {
        const cardCat = card.getAttribute('data-category');
        if (category === 'all' || cardCat === category) {
          card.style.display = 'flex';
        } else {
          card.style.display = 'none';
        }
      });
    }

    // FILTER AND SCROLL HELPER
    function filterAndScroll(category) {
      filterServices(category);
      const sec = document.getElementById('services');
      if (sec) {
        sec.scrollIntoView({ behavior: 'smooth' });
      }
    }
  </script>
@endpush
