@extends('layouts.app')

@php
  $aboutPage = $aboutPage ?? $page ?? \App\Models\Page::getPageWithSections('about');
  $currentLocale = current_locale();

  $heroSec = $aboutPage->section('hero');
  $overviewSec = $aboutPage->section('overview');
  $infraSec = $aboutPage->section('infrastructure');
  $statsSec = $aboutPage->section('stats');
  $clientsSec = $aboutPage->section('clients');
  $ctaSec = $aboutPage->section('cta');

  $heroEnabled = $aboutPage->isSectionEnabled('hero');
  $overviewEnabled = $aboutPage->isSectionEnabled('overview');
  $infraEnabled = $aboutPage->isSectionEnabled('infrastructure');
  $statsEnabled = $aboutPage->isSectionEnabled('stats');
  $clientsEnabled = $aboutPage->isSectionEnabled('clients');
  $ctaEnabled = $aboutPage->isSectionEnabled('cta');
@endphp

@section('seo')
  @include('components.seo', [
    'title' => (!empty($aboutPage->meta_title) ? $aboutPage->meta_title : (ui_trans('nav_about', 'About Us') . ' | ' . setting('site_name', 'Metal Plus India'))),
    'description' => (!empty($aboutPage->meta_description) ? $aboutPage->meta_description : 'Learn about Metal Plus India - leading ISO 9001:2015 certified manufacturer of precision metal fabrication, fire protection systems, rolling shutters, and industrial tanks in Indore, India.'),
    'ogImage' => $aboutPage->og_image_url ?? asset('images/fire-hydrant.png'),
  ])
@endsection

@section('content')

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
  @if($heroEnabled)
    <section class="py-14 sm:py-20 bg-gradient-to-b from-slate-900 via-slate-950 to-slate-950 border-b border-slate-800 relative">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 text-center">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-mono font-bold tracking-wider uppercase bg-teal-950/80 text-teal-300 border border-teal-500/30 mb-4">
          <i class="{{ $heroSec?->getSetting('badge_icon', 'fa-solid fa-certificate') }}"></i>
          <span>{{ $heroSec?->getSetting('badge_text', 'ISO 9001:2015 Accredited Facility') }}</span>
        </div>
        <h1 class="text-3xl sm:text-5xl font-black text-white tracking-tight mb-4">
          {{ $heroSec?->title ?? 'Engineering Excellence & Precision Fabrication' }}
        </h1>
        <p class="text-slate-300 max-w-3xl mx-auto text-sm sm:text-base leading-relaxed">
          {{ $heroSec?->content ?? 'Metal Plus India is an Indore-based premier heavy engineering and manufacturing enterprise specializing in high-tolerance metal products, turnkey fire protection, motorized rolling access, cleanroom systems, and industrial pressure vessels.' }}
        </p>
      </div>
    </section>
  @endif

  <!-- ==========================================
       COMPANY OVERVIEW & HIGHLIGHTS
       ========================================== -->
  @if($overviewEnabled || $infraEnabled)
    <section class="py-16 sm:py-20 bg-slate-950 border-b border-slate-800">
      <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
          
          <!-- Left Column: Story -->
          @if($overviewEnabled)
            <div class="{{ $infraEnabled ? 'lg:col-span-7' : 'lg:col-span-12' }} space-y-6">
              <div class="inline-flex items-center gap-2 text-xs font-mono font-bold uppercase tracking-wider text-teal-400">
                <span class="w-2 h-2 rounded-full bg-teal-400"></span>
                <span>{{ $overviewSec?->getSetting('kicker', 'Who We Are') }}</span>
              </div>

              <h2 class="text-2xl sm:text-4xl font-black text-white tracking-tight">
                {{ $overviewSec?->title ?? '25+ Years of Engineered Reliability for Critical Infrastructure' }}
              </h2>

              <div class="space-y-4 text-sm text-slate-300 leading-relaxed font-normal">
                @php
                  $paragraphs = $overviewSec?->getSetting('paragraphs');
                @endphp
                @if(!empty($paragraphs) && count($paragraphs) > 0)
                  @foreach($paragraphs as $p)
                    <p>{{ $p['text'] ?? '' }}</p>
                  @endforeach
                @else
                  <p>
                    Founded with a mission to bridge the gap between heavy structural strength and micrometer-precision fabrication, Metal Plus India has evolved into a trusted partner for aerospace, chemical, pharmaceutical, automotive, and commercial infrastructure projects across India and global export markets.
                  </p>
                  <p>
                    Operating from our state-of-the-art manufacturing works in Indore, Madhya Pradesh, our facility is equipped with multi-axis CNC fiber lasers, high-tonnage hydraulic press brakes, automated submerged arc welding, and complete blast-cleaning and epoxy coating lines.
                  </p>
                  <p>
                    Every product—from safety-critical fire rated steel doors to ASME-compliant process tanks and high-tensile anchor bolts—undergoes non-destructive examination (NDE), hydrostatic verification, and strict dimensional audits before dispatch.
                  </p>
                @endif
              </div>

              <!-- Feature Bullets -->
              @php
                $bullets = $overviewSec?->getSetting('bullets');
                if (empty($bullets)) {
                  $bullets = [
                    ['icon' => 'fa-solid fa-microchip', 'title' => 'CNC Precision', 'description' => 'Sub-millimeter accuracy laser cutting and programmable bending.', 'accent_color' => 'teal'],
                    ['icon' => 'fa-solid fa-shield-halved', 'title' => 'Certified Safety', 'description' => 'UL / CBRI / BIS compliant fire-rated assemblies up to 120 minutes.', 'accent_color' => 'amber'],
                  ];
                }
              @endphp

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                @foreach($bullets as $b)
                  @php
                    $bTheme = match($b['accent_color'] ?? 'teal') {
                      'amber' => ['bg' => 'bg-amber-500/10 border-amber-500/20 text-amber-400'],
                      'red' => ['bg' => 'bg-red-500/10 border-red-500/20 text-red-400'],
                      'cyan' => ['bg' => 'bg-cyan-500/10 border-cyan-500/20 text-cyan-400'],
                      default => ['bg' => 'bg-teal-500/10 border-teal-500/20 text-teal-400'],
                    };
                  @endphp
                  <div class="p-4 rounded-xl bg-slate-900/80 border border-slate-800 flex items-start gap-3">
                    <div class="w-9 h-9 rounded-lg {{ $bTheme['bg'] }} border flex items-center justify-center shrink-0">
                      <i class="{{ $b['icon'] ?? 'fa-solid fa-microchip' }}"></i>
                    </div>
                    <div>
                      <h4 class="text-sm font-bold text-white mb-1">{{ $b['title'] ?? '' }}</h4>
                      <p class="text-xs text-slate-400">{{ $b['description'] ?? '' }}</p>
                    </div>
                  </div>
                @endforeach
              </div>
            </div>
          @endif

          <!-- Right Column: Infrastructure Card -->
          @if($infraEnabled)
            <div class="{{ $overviewEnabled ? 'lg:col-span-5' : 'lg:col-span-12' }}">
              <div class="p-8 rounded-2xl bg-gradient-to-br from-slate-900 via-slate-900/90 to-slate-950 border border-slate-800 relative shadow-2xl">
                <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                  <i class="{{ $infraSec?->getSetting('icon', 'fa-solid fa-industry') }} text-teal-400"></i>
                  <span>{{ $infraSec?->title ?? 'Core Manufacturing Infrastructure' }}</span>
                </h3>

                @php
                  $infraItems = $infraSec?->getSetting('items');
                  if (empty($infraItems)) {
                    $infraItems = [
                      ['label' => 'CNC Fiber Laser Cutting', 'spec' => 'Bed size up to 2m x 6m, sheet thickness up to 25mm mild steel / 16mm stainless.'],
                      ['label' => 'CNC Hydraulic Brakes', 'spec' => '400-ton capacity with multi-axis backgauge for complex profiles.'],
                      ['label' => 'Automated Welding Bays', 'spec' => 'GMAW, GTAW, and submerged arc welding qualified to ASME Section IX.'],
                      ['label' => 'Rolling & Forming', 'spec' => 'Plate bending rolls up to 30mm thickness for vessel shells and ducting.'],
                      ['label' => 'Surface Finishing', 'spec' => 'Automated grit blasting, 7-tank chemical pre-treatment, and electrostatic powder coating.'],
                    ];
                  }
                @endphp

                <ul class="space-y-3.5 text-xs text-slate-300">
                  @foreach($infraItems as $item)
                    <li class="flex items-start gap-2.5">
                      <i class="fa-solid fa-circle-check text-teal-400 mt-0.5 text-xs"></i>
                      <span><strong>{{ $item['label'] ?? '' }}:</strong> {{ $item['spec'] ?? '' }}</span>
                    </li>
                  @endforeach
                </ul>

                <div class="mt-6 pt-5 border-t border-slate-800 flex items-center justify-between text-xs">
                  <span class="text-slate-400">{{ $infraSec?->getSetting('location_label', 'Facility Location:') }}</span>
                  <span class="text-white font-mono font-bold">{{ $infraSec?->getSetting('location_value', setting('office_location', 'Indore, Madhya Pradesh, India')) }}</span>
                </div>
              </div>
            </div>
          @endif

        </div>
      </div>
    </section>
  @endif

  <!-- ==========================================
       STATS STRIP
       ========================================== -->
  @if($statsEnabled)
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
  @endif

  <!-- ==========================================
       CLIENTS LOGO GRID
       ========================================== -->
  @if($clientsEnabled && $clients->count() > 0)
    <section class="py-16 bg-slate-950 border-b border-slate-800">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 text-center">
        <h3 class="text-xs font-mono font-bold uppercase tracking-wider text-slate-400 mb-8">
          {{ $clientsSec?->getSetting('heading', 'Trusted by Industry Leaders Across Key Sectors') }}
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
  @if($ctaEnabled)
    <section class="py-16 bg-gradient-to-r from-teal-950 via-slate-900 to-amber-950">
      <div class="max-w-5xl mx-auto px-4 sm:px-6 text-center space-y-6">
        <h2 class="text-2xl sm:text-4xl font-black text-white tracking-tight">
          {{ $ctaSec?->title ?? 'Ready to Discuss Your Project Requirements?' }}
        </h2>
        <p class="text-slate-300 max-w-2xl mx-auto text-sm sm:text-base">
          {{ $ctaSec?->subtitle ?? 'Our engineering desk is ready to review your specifications and provide competitive turnkey estimates with verified timelines.' }}
        </p>
        <div class="flex flex-wrap items-center justify-center gap-4 pt-2">
          @php
            $btn1Url = $ctaSec?->getSetting('btn1_url', 'openRfqModal');
            $btn1Text = $ctaSec?->getSetting('btn1_text', ui_trans('btn_request_quote', 'Request Custom Proposal'));
          @endphp
          @if($btn1Url === 'openRfqModal')
            <button onclick="openRfqModal('General Engineering Consultation')" class="px-7 py-3.5 bg-gradient-to-r from-teal-500 to-amber-500 hover:from-teal-400 hover:to-amber-400 text-slate-950 font-black rounded-xl text-xs uppercase tracking-wider transition shadow-xl">
              {{ $btn1Text }}
            </button>
          @else
            <a href="{{ $btn1Url }}" class="px-7 py-3.5 bg-gradient-to-r from-teal-500 to-amber-500 hover:from-teal-400 hover:to-amber-400 text-slate-950 font-black rounded-xl text-xs uppercase tracking-wider transition shadow-xl">
              {{ $btn1Text }}
            </a>
          @endif

          @php
            $btn2Url = $ctaSec?->getSetting('btn2_url', route('contact', ['locale' => $currentLocale]));
            if ($btn2Url === '/contact-us') {
              $btn2Url = route('contact', ['locale' => $currentLocale]);
            }
            $btn2Text = $ctaSec?->getSetting('btn2_text', ui_trans('nav_contact', 'Contact Engineering Team'));
          @endphp
          <a href="{{ $btn2Url }}" class="px-7 py-3.5 bg-slate-900 hover:bg-slate-800 text-white font-bold rounded-xl text-xs uppercase tracking-wider border border-slate-700 transition">
            {{ $btn2Text }}
          </a>
        </div>
      </div>
    </section>
  @endif

@endsection
