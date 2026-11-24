@extends('layouts.app')

@section('seo')
  @include('components.seo', [
    'title' => ui_trans('nav_about', 'About Us') . ' | ' . setting('site_name', 'Metal Plus India'),
    'description' => 'Learn about Metal Plus India - leading ISO 9001:2015 certified manufacturer of precision metal fabrication, fire protection systems, rolling shutters, and industrial tanks in Indore, India.',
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
      <span class="text-teal-400 font-semibold">{{ ui_trans('nav_about', 'About Us') }}</span>
    </div>
  </div>

  <!-- ==========================================
       HERO BANNER
       ========================================== -->
  <section class="py-14 sm:py-20 bg-gradient-to-b from-slate-900 via-slate-950 to-slate-950 border-b border-slate-800 relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 text-center">
      <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-mono font-bold tracking-wider uppercase bg-teal-950/80 text-teal-300 border border-teal-500/30 mb-4">
        <i class="fa-solid fa-certificate"></i>
        <span>ISO 9001:2015 Accredited Facility</span>
      </div>
      <h1 class="text-3xl sm:text-5xl font-black text-white tracking-tight mb-4">
        Engineering Excellence & Precision Fabrication
      </h1>
      <p class="text-slate-300 max-w-3xl mx-auto text-sm sm:text-base leading-relaxed">
        Metal Plus India is an Indore-based premier heavy engineering and manufacturing enterprise specializing in high-tolerance metal products, turnkey fire protection, motorized rolling access, cleanroom systems, and industrial pressure vessels.
      </p>
    </div>
  </section>

  <!-- ==========================================
       COMPANY OVERVIEW & HIGHLIGHTS
       ========================================== -->
  <section class="py-16 sm:py-20 bg-slate-950 border-b border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        
        <!-- Left Column: Story -->
        <div class="lg:col-span-7 space-y-6">
          <div class="inline-flex items-center gap-2 text-xs font-mono font-bold uppercase tracking-wider text-teal-400">
            <span class="w-2 h-2 rounded-full bg-teal-400"></span>
            <span>Who We Are</span>
          </div>

          <h2 class="text-2xl sm:text-4xl font-black text-white tracking-tight">
            25+ Years of Engineered Reliability for Critical Infrastructure
          </h2>

          <div class="space-y-4 text-sm text-slate-300 leading-relaxed font-normal">
            <p>
              Founded with a mission to bridge the gap between heavy structural strength and micrometer-precision fabrication, Metal Plus India has evolved into a trusted partner for aerospace, chemical, pharmaceutical, automotive, and commercial infrastructure projects across India and global export markets.
            </p>
            <p>
              Operating from our state-of-the-art manufacturing works in Indore, Madhya Pradesh, our facility is equipped with multi-axis CNC fiber lasers, high-tonnage hydraulic press brakes, automated submerged arc welding, and complete blast-cleaning and epoxy coating lines.
            </p>
            <p>
              Every product—from safety-critical fire rated steel doors to ASME-compliant process tanks and high-tensile anchor bolts—undergoes non-destructive examination (NDE), hydrostatic verification, and strict dimensional audits before dispatch.
            </p>
          </div>

          <!-- Feature Bullets -->
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
            <div class="p-4 rounded-xl bg-slate-900/80 border border-slate-800 flex items-start gap-3">
              <div class="w-9 h-9 rounded-lg bg-teal-500/10 border border-teal-500/20 text-teal-400 flex items-center justify-center shrink-0">
                <i class="fa-solid fa-microchip"></i>
              </div>
              <div>
                <h4 class="text-sm font-bold text-white mb-1">CNC Precision</h4>
                <p class="text-xs text-slate-400">Sub-millimeter accuracy laser cutting and programmable bending.</p>
              </div>
            </div>

            <div class="p-4 rounded-xl bg-slate-900/80 border border-slate-800 flex items-start gap-3">
              <div class="w-9 h-9 rounded-lg bg-amber-500/10 border border-amber-500/20 text-amber-400 flex items-center justify-center shrink-0">
                <i class="fa-solid fa-shield-halved"></i>
              </div>
              <div>
                <h4 class="text-sm font-bold text-white mb-1">Certified Safety</h4>
                <p class="text-xs text-slate-400">UL / CBRI / BIS compliant fire-rated assemblies up to 120 minutes.</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Right Column: Infrastructure Card -->
        <div class="lg:col-span-5">
          <div class="p-8 rounded-2xl bg-gradient-to-br from-slate-900 via-slate-900/90 to-slate-950 border border-slate-800 relative shadow-2xl">
            <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
              <i class="fa-solid fa-industry text-teal-400"></i>
              <span>Core Manufacturing Infrastructure</span>
            </h3>

            <ul class="space-y-3.5 text-xs text-slate-300">
              <li class="flex items-start gap-2.5">
                <i class="fa-solid fa-circle-check text-teal-400 mt-0.5 text-xs"></i>
                <span><strong>CNC Fiber Laser Cutting:</strong> Bed size up to 2m x 6m, sheet thickness up to 25mm mild steel / 16mm stainless.</span>
              </li>
              <li class="flex items-start gap-2.5">
                <i class="fa-solid fa-circle-check text-teal-400 mt-0.5 text-xs"></i>
                <span><strong>CNC Hydraulic Brakes:</strong> 400-ton capacity with multi-axis backgauge for complex profiles.</span>
              </li>
              <li class="flex items-start gap-2.5">
                <i class="fa-solid fa-circle-check text-teal-400 mt-0.5 text-xs"></i>
                <span><strong>Automated Welding Bays:</strong> GMAW, GTAW, and submerged arc welding qualified to ASME Section IX.</span>
              </li>
              <li class="flex items-start gap-2.5">
                <i class="fa-solid fa-circle-check text-teal-400 mt-0.5 text-xs"></i>
                <span><strong>Rolling & Forming:</strong> Plate bending rolls up to 30mm thickness for vessel shells and ducting.</span>
              </li>
              <li class="flex items-start gap-2.5">
                <i class="fa-solid fa-circle-check text-teal-400 mt-0.5 text-xs"></i>
                <span><strong>Surface Finishing:</strong> Automated grit blasting, 7-tank chemical pre-treatment, and electrostatic powder coating.</span>
              </li>
            </ul>

            <div class="mt-6 pt-5 border-t border-slate-800 flex items-center justify-between text-xs">
              <span class="text-slate-400">Facility Location:</span>
              <span class="text-white font-mono font-bold">{{ setting('office_location', 'Indore, Madhya Pradesh, India') }}</span>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ==========================================
       STATS STRIP
       ========================================== -->
  <section class="py-12 bg-slate-900 border-b border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
      <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
        @foreach($stats as $stat)
          <div class="p-6 rounded-xl bg-slate-950/60 border border-slate-800">
            <div class="text-3xl sm:text-4xl font-black text-transparent bg-clip-text bg-gradient-to-r from-teal-400 to-amber-400 mb-1">
              {{ $stat->value }}
            </div>
            <div class="text-xs font-bold uppercase tracking-wider text-white mb-0.5">
              {{ $stat->label }}
            </div>
            @if($stat->sublabel)
              <div class="text-[11px] text-slate-400 font-normal">
                {{ $stat->sublabel }}
              </div>
            @endif
          </div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- ==========================================
       CLIENTS LOGO GRID
       ========================================== -->
  @if($clients->count() > 0)
    <section class="py-16 bg-slate-950 border-b border-slate-800">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 text-center">
        <h3 class="text-xs font-mono font-bold uppercase tracking-wider text-slate-400 mb-8">
          Trusted by Industry Leaders Across Key Sectors
        </h3>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-6 items-center">
          @foreach($clients as $client)
            <div class="p-5 rounded-xl bg-slate-900/60 border border-slate-800/80 hover:border-teal-500/30 transition flex items-center justify-center min-h-[90px]">
              @if(!empty($client->logo))
                <img src="{{ media_url($client->logo, 'images/logo/logo-1.png') }}" 
                     onerror="this.src='{{ asset('images/logo/logo-1.png') }}'"
                     alt="{{ $client->name }}" 
                     class="max-h-12 max-w-[120px] object-contain filter grayscale hover:grayscale-0 transition duration-300">
              @else
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">{{ $client->name }}</span>
              @endif
            </div>
          @endforeach
        </div>
      </div>
    </section>
  @endif

  <!-- ==========================================
       CTA SECTION
       ========================================== -->
  <section class="py-16 bg-gradient-to-r from-teal-950 via-slate-900 to-amber-950">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 text-center space-y-6">
      <h2 class="text-2xl sm:text-4xl font-black text-white tracking-tight">
        Ready to Discuss Your Project Requirements?
      </h2>
      <p class="text-slate-300 max-w-2xl mx-auto text-sm sm:text-base">
        Our engineering desk is ready to review your specifications and provide competitive turnkey estimates with verified timelines.
      </p>
      <div class="flex flex-wrap items-center justify-center gap-4 pt-2">
        <button onclick="openRfqModal('General Engineering Consultation')" class="px-7 py-3.5 bg-gradient-to-r from-teal-500 to-amber-500 hover:from-teal-400 hover:to-amber-400 text-slate-950 font-black rounded-xl text-xs uppercase tracking-wider transition shadow-xl">
          {{ ui_trans('btn_request_quote', 'Request Custom Proposal') }}
        </button>
        <a href="{{ route('contact', ['locale' => $currentLocale]) }}" class="px-7 py-3.5 bg-slate-900 hover:bg-slate-800 text-white font-bold rounded-xl text-xs uppercase tracking-wider border border-slate-700 transition">
          {{ ui_trans('nav_contact', 'Contact Engineering Team') }}
        </a>
      </div>
    </div>
  </section>

@endsection
