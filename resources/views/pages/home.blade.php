@extends('layouts.app')

@php
  $homePage = $homePage ?? $page ?? \App\Models\Page::getPageWithSections('home');
  $currentLocale = current_locale();

  $heroSec = $homePage->section('hero');
  $statsSec = $homePage->section('stats');
  $servicesSec = $homePage->section('services');
  $consultationSec = $homePage->section('consultation');
  $aboutIntroSec = $homePage->section('about_intro');

  $heroEnabled = $homePage->isSectionEnabled('hero');
  $statsEnabled = $homePage->isSectionEnabled('stats');
  $servicesEnabled = $homePage->isSectionEnabled('services');
  $consultationEnabled = $homePage->isSectionEnabled('consultation');
  $aboutIntroEnabled = $homePage->isSectionEnabled('about_intro');

  $firstCategory = $categories->first();
  $defaultCategorySlug = $firstCategory ? $firstCategory->slug : 'all';
@endphp

@section('seo')
  @include('components.seo', [
    'title' => (!empty($homePage->meta_title) ? $homePage->meta_title : (setting('site_name', 'Metal Plus India') . ' | Precision Metal Manufacturing')),
    'description' => (!empty($homePage->meta_description) ? $homePage->meta_description : setting('default_meta_description')),
    'ogImage' => $homePage->og_image_url ?? asset('images/fire-hydrant.png'),
  ])
@endsection

@section('content')

  <!-- ===================================================================
       HERO SECTION (ACTIVE MOTION VIDEO / IMAGE BACKGROUND)
       =================================================================== -->
  @if($heroEnabled)
    @php
      $mediaType = $heroSec?->getSetting('media_type', $hero->media_type ?? 'video');
      $videoFile = $heroSec?->getSetting('video_file') ?: ($hero->video_file ?? 'video/RR-PLAST-FRONT-PAGE-SLIDE-DESKTOP.mp4');
      $videoPoster = $heroSec?->getSetting('video_poster') ?: ($hero->video_poster ?? 'images/fire-hydrant.png');
      $heroImage = $heroSec?->getSetting('image') ?: ($hero->image ?? 'images/fire-hydrant.png');
      $heroBadgeText = $heroSec ? $heroSec->getSetting('badge_text') : ($hero->badge_text ?? null);
      $heroBadgeIcon = $heroSec ? $heroSec->getSetting('badge_icon') : ($hero->badge_icon ?? 'fa-solid fa-circle-dot');
      $heroTitle = $heroSec ? $heroSec->title : ($hero->title ?? null);
      $heroSubtitle = $heroSec ? $heroSec->subtitle : ($hero->description ?? null);
      $heroBtn1Text = $heroSec ? $heroSec->getSetting('button1_text') : ($hero->button1_label ?? null);
      $heroBtn1Url = $heroSec ? $heroSec->getSetting('button1_url') : ($hero->button1_url ?? '#services');
      $heroBtn2Text = $heroSec ? $heroSec->getSetting('button2_text') : ($hero->button2_label ?? null);
      $heroBtn2Url = $heroSec ? $heroSec->getSetting('button2_url') : ($hero->button2_url ?? '#contact');
      $hasHeroContent = !empty(trim($heroTitle ?? '')) || !empty(trim($heroBadgeText ?? '')) || !empty(trim($heroSubtitle ?? '')) || !empty(trim($heroBtn1Text ?? '')) || !empty(trim($heroBtn2Text ?? ''));
    @endphp

    <section id="home"
      class="relative bg-slate-950 text-white overflow-hidden flex items-center {{ ($mediaType !== 'image' && !$hasHeroContent) ? 'hero-video-showcase' : '' }}">

      @if($mediaType === 'image')
        <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ media_url($heroImage) }}');"></div>
      @else
        <!-- Foreground Crisp Motion Video (Local / Uploaded MP4) -->
        <div class="hero-video-wrap">
          <video id="bgMotionVideo" autoplay loop playsinline preload="auto"
                 poster="{{ media_url($videoPoster) }}">
            <source src="{{ media_url($videoFile) }}" type="video/mp4">
            Your browser does not support the video tag.
          </video>
        </div>

        <!-- Visible Sound On / Sound Off Toggle & Policy Fallback Prompt (Bottom-Left) -->
        <div class="absolute bottom-3 left-3 sm:bottom-6 sm:left-6 z-30 flex flex-wrap items-center gap-2 max-w-[calc(100%-1.5rem)]">
          <button
            type="button"
            id="heroVideoSoundToggle"
            data-sound-state="muted"
            aria-label="Turn sound on for homepage video"
            aria-pressed="false"
            class="inline-flex items-center gap-2 rounded-full bg-slate-950/85 hover:bg-slate-900 text-white border border-white/25 px-3.5 py-2 sm:px-4 sm:py-2.5 text-xs font-bold tracking-wide shadow-xl transition focus:outline-none focus:ring-2 focus:ring-teal-400 cursor-pointer"
          >
            <!-- Volume 2 SVG (Shown only when audio is actually active) -->
            <svg id="heroVideoSoundIconOn" data-icon="volume-2" class="hidden w-4 h-4 text-teal-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M11 4.702a.705.705 0 0 0-1.203-.498L6.413 7.587A1.4 1.4 0 0 1 5.416 8H3a1 1 0 0 0-1 1v6a1 1 0 0 0 1 1h2.416a1.4 1.4 0 0 1 .997.413l3.383 3.384A.705.705 0 0 0 11 19.298z"/>
              <path d="M16 9a5 5 0 0 1 0 6"/>
              <path d="M19.364 18.364a9 9 0 0 0 0-12.728"/>
            </svg>
            <!-- Volume X SVG (Shown when muted or awaiting activation) -->
            <svg id="heroVideoSoundIconOff" data-icon="volume-x" class="w-4 h-4 text-teal-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M11 4.702a.705.705 0 0 0-1.203-.498L6.413 7.587A1.4 1.4 0 0 1 5.416 8H3a1 1 0 0 0-1 1v6a1 1 0 0 0 1 1h2.416a1.4 1.4 0 0 1 .997.413l3.383 3.384A.705.705 0 0 0 11 19.298z"/>
              <line x1="22" x2="16" y1="9" y2="15"/>
              <line x1="16" x2="22" y1="9" y2="15"/>
            </svg>
            <span id="heroVideoSoundLabel">Sound Off</span>
          </button>

          <!-- Clear activation prompt shown only if browser blocks initial audible autoplay -->
          <span
            id="heroVideoSoundPrompt"
            role="status"
            aria-live="polite"
            class="hidden rounded-full bg-teal-600/95 text-white border border-teal-400/50 px-3 py-1.5 text-[11px] sm:text-xs font-semibold shadow-lg pointer-events-none"
          >
            Tap or click anywhere to enable sound
          </span>
        </div>
      @endif

      @if($mediaType === 'image' || $hasHeroContent)
        <!-- Contrast gradient applied only when static image or overlay copy is active -->
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/60 via-slate-950/15 to-transparent z-10 pointer-events-none"></div>
      @endif

      <!-- Hero Content Overlay -->

      @if($hasHeroContent)
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-12 relative z-20 w-full flex items-center">
          <div class="max-w-3xl space-y-4">
            @if(!empty(trim($heroBadgeText ?? '')))
              <div class="inline-flex items-center gap-2 bg-slate-900/80 backdrop-blur-md border border-teal-500/40 px-3.5 py-1.5 rounded-full text-teal-300 text-[11px] font-extrabold uppercase tracking-widest shadow-xl">
                @if(!empty($heroBadgeIcon))
                  <i class="{{ $heroBadgeIcon }} text-teal-400"></i>
                @endif
                <span>{{ $heroBadgeText }}</span>
              </div>
            @endif

            @if(!empty(trim($heroTitle ?? '')))
              <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black text-white tracking-tight leading-tight drop-shadow-md">
                {{ $heroTitle }}
              </h1>
            @endif

            @if(!empty(trim($heroSubtitle ?? '')))
              <p class="text-xs sm:text-sm md:text-base text-slate-200 leading-relaxed max-w-2xl drop-shadow">
                {{ $heroSubtitle }}
              </p>
            @endif

            @if(!empty(trim($heroBtn1Text ?? '')) || !empty(trim($heroBtn2Text ?? '')))
              <div class="pt-2 flex flex-wrap items-center gap-3">
                @if(!empty(trim($heroBtn1Text ?? '')))
                  <a href="{{ $heroBtn1Url ?: '#services' }}" class="bg-teal-600 hover:bg-teal-500 text-white font-extrabold text-xs uppercase px-6 py-3.5 rounded-xl transition shadow-xl shadow-teal-950/40 flex items-center gap-2">
                    <span>{{ $heroBtn1Text }}</span>
                    <i class="fa-solid fa-arrow-right text-[11px]"></i>
                  </a>
                @endif
                @if(!empty(trim($heroBtn2Text ?? '')))
                  <a href="{{ $heroBtn2Url ?: '#contact' }}" class="bg-slate-900/80 hover:bg-slate-800 backdrop-blur-md border border-slate-700 text-white font-extrabold text-xs uppercase px-6 py-3.5 rounded-xl transition flex items-center gap-2">
                    <span>{{ $heroBtn2Text }}</span>
                  </a>
                @endif
              </div>
            @endif
          </div>
        </div>
      @else
        <div class="max-w-7xl mx-auto px-4 py-20 relative z-20 w-full flex justify-end items-center pointer-events-none">
        </div>
      @endif
    </section>
  @endif

  <!-- ===================================================================
       METRIC COUNTERS: EXPANDED INDUSTRIAL SHOWCASE
       =================================================================== -->
  @if($statsEnabled)
    <section
      id="proven-benchmarks-section"
      class="py-8 bg-gradient-to-b from-slate-900 via-slate-950 to-slate-900 text-white relative z-20 overflow-hidden border-y border-slate-800 shadow-2xl">
      <!-- Ambient Glow Orbs -->
      <div class="absolute -top-24 left-1/4 w-96 h-96 bg-teal-500/10 rounded-full blur-3xl pointer-events-none"></div>
      <div class="absolute -bottom-24 right-1/4 w-96 h-96 bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>
      <!-- Industrial Dot Matrix Pattern -->
      <div
        class="absolute inset-0 bg-[radial-gradient(#334155_1px,transparent_1px)] [background-size:24px_24px] opacity-40 pointer-events-none">
      </div>

      <div class="max-w-7xl mx-auto px-4 sm:px-6 relative z-10">

        <!-- Top Section Kicker -->
        @php
          $statsKicker = $statsSec ? $statsSec->getSetting('kicker') : 'PROVEN INDUSTRIAL BENCHMARKS & VERIFIED TRACK RECORD';
        @endphp
        @if(!empty(trim($statsKicker ?? '')))
          <div class="text-center max-w-2xl mx-auto mb-10">
            <div
              class="inline-flex items-center gap-2 bg-slate-800/80 border border-teal-500/30 px-4 py-1.5 rounded-full text-teal-300 text-[11px] font-extrabold uppercase tracking-widest shadow-inner">
              <span class="w-2 h-2 rounded-full bg-teal-400 animate-ping"></span>
              <span>{{ $statsKicker }}</span>
            </div>
          </div>
        @endif

        @php
          $customStats = $statsSec?->getSetting('items');
          $statStyles = [
            0 => ['border' => 'hover:border-amber-400/60', 'line' => 'from-amber-500 to-amber-300', 'iconBg' => 'bg-amber-500/10 border-amber-500/30 text-amber-400', 'badge' => 'text-amber-300/80 bg-amber-950/60 border-amber-500/30', 'textGrad' => 'from-amber-300 via-amber-400 to-yellow-500', 'hoverText' => 'group-hover:text-amber-300', 'footerIcon' => 'text-amber-300', 'footerText' => 'Central Indore HQ', 'est' => 'EST. 1999', 'icon' => 'fa-solid fa-award'],
            1 => ['border' => 'hover:border-teal-400/60', 'line' => 'from-teal-500 to-teal-300', 'iconBg' => 'bg-teal-500/10 border-teal-500/30 text-teal-400', 'badge' => 'text-teal-300/80 bg-teal-950/60 border-teal-500/30', 'textGrad' => 'from-teal-300 via-teal-400 to-emerald-400', 'hoverText' => 'group-hover:text-teal-300', 'footerIcon' => 'text-teal-300', 'footerText' => 'Custom Profiles', 'est' => 'CNC TOOLING', 'icon' => 'fa-solid fa-boxes-stacked'],
            2 => ['border' => 'hover:border-red-400/60', 'line' => 'from-red-500 to-amber-400', 'iconBg' => 'bg-red-500/10 border-red-500/30 text-red-400', 'badge' => 'text-red-300/80 bg-red-950/60 border-red-500/30', 'textGrad' => 'from-red-400 via-amber-300 to-yellow-400', 'hoverText' => 'group-hover:text-red-300', 'footerIcon' => 'text-red-300', 'footerText' => 'Zero-Defect Policy', 'est' => 'CBRI / NABL', 'icon' => 'fa-solid fa-shield-halved'],
            3 => ['border' => 'hover:border-cyan-400/60', 'line' => 'from-cyan-500 to-teal-300', 'iconBg' => 'bg-cyan-500/10 border-cyan-500/30 text-cyan-400', 'badge' => 'text-cyan-300/80 bg-cyan-950/60 border-cyan-500/30', 'textGrad' => 'from-cyan-300 via-teal-300 to-blue-400', 'hoverText' => 'group-hover:text-cyan-300', 'footerIcon' => 'text-cyan-300', 'footerText' => 'Turnkey Logistics', 'est' => 'WORLDWIDE', 'icon' => 'fa-solid fa-earth-americas'],
          ];
        @endphp

        <!-- 4 High-Impact Metric Cards Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

          @if(!empty($customStats) && count($customStats) > 0)
            @foreach($customStats as $idx => $st)
              @php
                $val = trim($st['value'] ?? '');
                $lbl = trim($st['label'] ?? '');
                if (empty($val) && empty($lbl)) {
                  continue;
                }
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
                      <i class="{{ !empty($st['icon']) ? $st['icon'] : $style['icon'] }}"></i>
                    </div>
                    @if(!empty(trim($st['badge'] ?? '')))
                      <span
                        class="text-[10px] font-mono font-bold uppercase tracking-wider {{ $style['badge'] }} border px-2 py-0.5 rounded-full">
                        {{ $st['badge'] }}
                      </span>
                    @endif
                  </div>

                  @if(!empty($val))
                    <div
                      class="text-4xl sm:text-5xl lg:text-6xl font-black text-transparent bg-clip-text bg-gradient-to-r {{ $style['textGrad'] }} tracking-tight leading-none mb-2">
                      {{ $val }}
                    </div>
                  @endif

                  @if(!empty($lbl))
                    <h3 id="stat-{{ $idx + 1 }}"
                      class="text-base font-extrabold text-white {{ $style['hoverText'] }} transition-colors tracking-tight uppercase">
                      {{ $lbl }}
                    </h3>
                  @endif

                  @if(!empty(trim($st['sublabel'] ?? '')))
                    <p class="text-xs text-slate-400 mt-2.5 leading-relaxed font-normal">
                      {{ $st['sublabel'] }}
                    </p>
                  @endif
                </div>

                @if(!empty(trim($st['footer_text'] ?? '')) || !empty(trim($st['footer_est'] ?? '')))
                  <div
                    class="mt-5 pt-4 border-t border-slate-800/80 flex items-center justify-between text-[11px] text-slate-400">
                    @if(!empty(trim($st['footer_text'] ?? '')))
                      <span class="inline-flex items-center gap-1.5 {{ $style['footerIcon'] }} font-semibold">
                        <i class="fa-solid fa-circle-check text-[10px]"></i> {{ $st['footer_text'] }}
                      </span>
                    @endif
                    @if(!empty(trim($st['footer_est'] ?? '')))
                      <span class="font-mono text-[10px] text-slate-500">{{ $st['footer_est'] }}</span>
                    @endif
                  </div>
                @endif
              </div>
            @endforeach
          @else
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
          @endif

        </div>

      </div>
    </section>
  @endif

  <!-- ===================================================================
       OUR SERVICES SECTION (Reference: https://metalplusindia.com/)
       =================================================================== -->
  @if($servicesEnabled)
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
        @php
          $sBadge = $servicesSec ? $servicesSec->getSetting('badge_text') : 'PREMIER DESTINATION FOR ADVANCED METAL FABRICATION, FIRE PROTECTION & INDUSTRIAL AUTOMATION';
          $sTitle = $servicesSec ? $servicesSec->title : 'Specialized Industrial Services & Turnkey Solutions';
          $sHighlight = $servicesSec ? $servicesSec->getSetting('title_highlight') : 'Services & Turnkey Solutions';
          $portalUrl = $servicesSec ? $servicesSec->getSetting('portal_url') : 'https://metalplusindia.com/';
          $portalText = $servicesSec ? $servicesSec->getSetting('portal_text') : 'metalplusindia.com';
          $portalLabel = $servicesSec ? $servicesSec->getSetting('portal_label') : 'Official Portal:';
        @endphp
        @if(!empty(trim($sBadge ?? '')) || !empty(trim($sTitle ?? '')) || !empty(trim($portalText ?? '')))
          <div class="text-center max-w-4xl mx-auto mb-14">
            <!-- Top Authority Badge -->
            @if(!empty(trim($sBadge ?? '')))
              <div
                class="inline-flex flex-wrap items-center justify-center gap-2 bg-white/95 border border-teal-600/40 text-teal-950 text-xs font-black px-5 py-2 rounded-full uppercase tracking-wider shadow-sm backdrop-blur-sm mb-5">
                <span class="w-2.5 h-2.5 rounded-full bg-teal-500 animate-ping"></span>
                <span>{{ $sBadge }}</span>
              </div>
            @endif

            <!-- Main Heading -->
            @if(!empty(trim($sTitle ?? '')))
              <h2 id="sec-title"
                class="text-3xl sm:text-5xl lg:text-6xl font-black text-slate-950 tracking-tight leading-tight">
                @if(!empty(trim($sHighlight ?? '')) && str_contains($sTitle, $sHighlight))
                  {!! str_replace($sHighlight, '<span class="text-transparent bg-clip-text bg-gradient-to-r from-teal-700 via-teal-600 to-amber-600">' . e($sHighlight) . '</span>', e($sTitle)) !!}
                @else
                  {{ $sTitle }}
                @endif
              </h2>
            @endif

            <!-- Official Domain Reference Strip -->
            @if(!empty(trim($portalText ?? '')))
              <div
                class="mt-5 inline-flex flex-wrap items-center justify-center gap-4 bg-slate-100/80 border border-slate-200/90 px-5 py-2.5 rounded-2xl text-xs text-slate-600 shadow-2xs">
                <div class="flex items-center gap-1.5 font-medium">
                  @if(!empty(trim($portalLabel ?? '')))
                    <span class="text-slate-400">{{ $portalLabel }}</span>
                  @endif
                  @if(!empty(trim($portalUrl ?? '')))
                    <a href="{{ $portalUrl }}" target="_blank" rel="noopener noreferrer"
                      class="text-teal-700 font-extrabold hover:text-amber-600 hover:underline inline-flex items-center gap-1 transition">
                      <span>{{ $portalText }}</span> <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                    </a>
                  @else
                    <span class="text-teal-700 font-extrabold">{{ $portalText }}</span>
                  @endif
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
            @endif
          </div>
        @endif

        <!-- 4-Pillar Capability Highlight Ribbon -->
        @php
          $pillars = $servicesSec ? $servicesSec->getSetting('capability_ribbon') : null;
          if ($pillars === null) {
            $pillars = [
              ['icon' => 'fa-solid fa-gears', 'title' => 'CNC Stamping & Forming', 'description' => 'Heavy gauge sheet profiling', 'accent_color' => 'teal'],
              ['icon' => 'fa-solid fa-fire-extinguisher', 'title' => 'Up to 240 Mins Fire Rated', 'description' => 'Certified life-safety barrier doors', 'accent_color' => 'red'],
              ['icon' => 'fa-solid fa-bolt', 'title' => 'Motorized Automation', 'description' => 'High-torque 0.2 m/s smart drives', 'accent_color' => 'amber'],
              ['icon' => 'fa-solid fa-database', 'title' => 'ASME & IS Tanks/Piping', 'description' => 'Hydrostatic test certified vessels', 'accent_color' => 'cyan'],
            ];
          }
        @endphp

        @if(!empty($pillars) && count($pillars) > 0)
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-14">
            @foreach($pillars as $p)
              @php
                $pTitle = trim($p['title'] ?? '');
                $pDesc = trim($p['description'] ?? '');
                if (empty($pTitle) && empty($pDesc)) {
                  continue;
                }
                $pCol = $p['accent_color'] ?? 'teal';
                $iconBox = match($pCol) {
                  'red' => 'bg-red-50 text-red-600 border-red-200/60',
                  'amber' => 'bg-amber-50 text-amber-600 border-amber-200/60',
                  'cyan' => 'bg-cyan-50 text-cyan-700 border-cyan-200/60',
                  default => 'bg-teal-50 text-teal-700 border-teal-200/60',
                };
                $hColor = match($pCol) {
                  'red' => 'group-hover:text-red-600',
                  'amber' => 'group-hover:text-amber-600',
                  'cyan' => 'group-hover:text-cyan-700',
                  default => 'group-hover:text-teal-700',
                };
              @endphp
              <div
                class="bg-white/90 backdrop-blur-sm p-4 rounded-2xl border border-slate-200/80 shadow-[0_4px_20px_rgba(0,0,0,0.03)] hover:border-teal-500/50 hover:shadow-md transition group">
                <div class="flex items-center gap-3.5">
                  @if(!empty($p['icon']))
                    <div
                      class="w-10 h-10 rounded-xl {{ $iconBox }} border flex items-center justify-center text-lg group-hover:scale-110 transition-transform">
                      <i class="{{ $p['icon'] }}"></i>
                    </div>
                  @endif
                  <div>
                    @if(!empty($pTitle))
                      <div class="text-xs font-black text-slate-900 {{ $hColor }} transition-colors">{{ $pTitle }}</div>
                    @endif
                    @if(!empty($pDesc))
                      <div class="text-[11px] text-slate-500 mt-0.5">{{ $pDesc }}</div>
                    @endif
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        @endif

        <!-- Category Filter Tabs (Sleek Segmented Pill Control) -->
        @php
          $firstCategory = $categories->first();
          $defaultCategorySlug = $firstCategory ? $firstCategory->slug : 'all';
        @endphp
        <div class="flex items-center justify-center mb-12">
          <div
            class="inline-flex flex-wrap items-center justify-center p-1.5 bg-slate-200/90 border border-slate-300 rounded-2xl shadow-inner gap-1.5 backdrop-blur-sm max-w-full">
            
            <button onclick="filterServices('all')" id="filter-btn-all"
              class="service-filter-btn px-4 py-2.5 text-xs rounded-xl {{ $defaultCategorySlug === 'all' ? 'bg-slate-950 text-white shadow-md font-extrabold' : 'font-bold text-slate-700 hover:text-slate-950 hover:bg-white/80' }} transition flex items-center gap-2">
              <i class="fa-solid fa-shapes {{ $defaultCategorySlug === 'all' ? 'text-teal-400' : 'text-teal-600' }}"></i> 
              <span>All Divisions</span> 
              <span class="filter-badge px-2 py-0.5 rounded-full text-[10px] font-mono {{ $defaultCategorySlug === 'all' ? 'bg-slate-800 text-teal-300' : 'bg-slate-300/80 text-slate-800' }}">
                {{ $services->count() }}
              </span>
            </button>

            @foreach($categories as $cat)
              @php
                $isDefault = ($cat->slug === $defaultCategorySlug);
                $catCount = $cat->services_count ?? $services->where('category_id', $cat->id)->count();
                $catIcon = !empty($cat->icon) ? $cat->icon : 'fa-solid fa-cube';
              @endphp
              <button onclick="filterServices('{{ $cat->slug }}')" id="filter-btn-{{ $cat->slug }}"
                data-category-slug="{{ $cat->slug }}"
                data-category-id="{{ $cat->id }}"
                class="service-filter-btn px-4 py-2.5 text-xs rounded-xl {{ $isDefault ? 'bg-slate-950 text-white shadow-md font-extrabold' : 'font-bold text-slate-700 hover:text-slate-950 hover:bg-white/80' }} transition flex items-center gap-2">
                <i class="{{ $catIcon }} {{ $isDefault ? 'text-teal-400' : 'text-teal-600' }}"></i> 
                <span>{{ $cat->name }}</span> 
                <span class="filter-badge px-2 py-0.5 rounded-full text-[10px] font-mono {{ $isDefault ? 'bg-slate-800 text-teal-300' : 'bg-slate-300/80 text-slate-800' }}">
                  {{ $catCount }}
                </span>
              </button>
            @endforeach
          </div>
        </div>

        <!-- Services Grid (Dynamic Services matching exact reference UI) -->
        <div id="services-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

          <!-- Clean Empty State Container when selected category has no services -->
          @php
            $initialMatchCount = $services->filter(fn($s) => $defaultCategorySlug === 'all' || $s->category?->slug === $defaultCategorySlug || (string)$s->category_id === (string)($firstCategory?->id))->count();
          @endphp
          <div id="services-empty-state"
            class="col-span-full py-16 px-6 text-center bg-white/80 backdrop-blur-sm rounded-3xl border border-dashed border-slate-300 shadow-sm"
            style="{{ $initialMatchCount === 0 ? 'display: block;' : 'display: none;' }}">
            <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-teal-50 border border-teal-200/60 text-teal-600 flex items-center justify-center text-2xl shadow-sm">
              <i class="fa-solid fa-boxes-packing"></i>
            </div>
            <h3 class="text-lg font-black text-slate-900 tracking-tight">
              No Services Currently Listed in this Division
            </h3>
            <p class="text-xs sm:text-sm text-slate-500 mt-2 max-w-md mx-auto leading-relaxed">
              We are actively expanding our catalog for this engineering division. Technical drawings and custom RFQs are accepted directly via our consultation desk.
            </p>
            <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
              <button onclick="openRfqModal('Custom Engineering Inquiry')"
                class="bg-slate-950 hover:bg-teal-700 text-white font-bold text-xs uppercase px-5 py-3 rounded-xl transition shadow flex items-center gap-2">
                <i class="fa-solid fa-paper-plane text-[10px]"></i>
                <span>Direct RFQ Inquiry</span>
              </button>
              <button onclick="filterServices('all')"
                class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs uppercase px-5 py-3 rounded-xl transition flex items-center gap-2">
                <i class="fa-solid fa-shapes text-teal-600"></i>
                <span>View All Divisions</span>
              </button>
            </div>
          </div>
          
          @foreach($services as $svc)
            @php
              $cat = $svc->category;
              $catSlug = $cat ? $cat->slug : 'all';
              $catName = $cat ? $cat->name : 'Fabrication';
              $isInitiallyVisible = ($defaultCategorySlug === 'all' || $catSlug === $defaultCategorySlug || (string)$svc->category_id === (string)($firstCategory?->id));

              $badgeColor = $svc->badge_color ?: ($cat?->badge_color ?: null);

              $accentLine = match($catSlug) {
                'fire', 'fire-protection' => 'from-red-600 via-amber-500 to-red-600',
                'shutters', 'rolling-shutters' => 'from-teal-600 via-amber-400 to-teal-600',
                'doors', 'industrial-doors' => 'from-teal-600 via-amber-400 to-teal-600',
                'bolts', 'foundation-bolts' => 'from-amber-500 via-teal-400 to-amber-500',
                'tanks', 'industrial-tanks' => 'from-teal-600 via-cyan-400 to-teal-600',
                default => 'from-teal-600 via-amber-400 to-teal-600',
              };

              $cardHoverBorder = match($catSlug) {
                'fire', 'fire-protection' => 'hover:border-red-500/60 hover:shadow-[0_25px_50px_rgba(239,68,68,0.12)]',
                'shutters', 'rolling-shutters' => 'hover:border-teal-500/60 hover:shadow-[0_25px_50px_rgba(20,184,166,0.12)]',
                'doors', 'industrial-doors' => 'hover:border-teal-500/60 hover:shadow-[0_25px_50px_rgba(20,184,166,0.12)]',
                'bolts', 'foundation-bolts' => 'hover:border-amber-500/60 hover:shadow-[0_25px_50px_rgba(245,158,11,0.12)]',
                'tanks', 'industrial-tanks' => 'hover:border-cyan-500/60 hover:shadow-[0_25px_50px_rgba(6,182,212,0.12)]',
                default => 'hover:border-teal-500/60 hover:shadow-[0_25px_50px_rgba(20,184,166,0.12)]',
              };

              $badgeBg = $badgeColor ?: match($catSlug) {
                'fire', 'fire-protection' => 'bg-red-600 text-white',
                'shutters', 'rolling-shutters' => 'bg-teal-700 text-white',
                'doors', 'industrial-doors' => 'bg-teal-800 text-white',
                'bolts', 'foundation-bolts' => 'bg-amber-600 text-white',
                'tanks', 'industrial-tanks' => 'bg-cyan-700 text-white',
                default => 'bg-teal-700 text-white',
              };

              $titleHover = match($catSlug) {
                'fire', 'fire-protection' => 'group-hover:text-red-600',
                'bolts', 'foundation-bolts' => 'group-hover:text-amber-600',
                'tanks', 'industrial-tanks' => 'group-hover:text-cyan-700',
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
              data-category="{{ $catSlug }}"
              data-category-id="{{ $svc->category_id }}"
              style="{{ $isInitiallyVisible ? 'display: flex;' : 'display: none;' }}">
              
              <div class="h-1.5 w-full bg-gradient-to-r {{ $accentLine }} opacity-90"></div>
              
              <div class="h-64 relative overflow-hidden bg-slate-950">
                <img
                  src="{{ media_url($svc->card_image ?: $svc->image, 'images/fire-hydrant.png') }}"
                  onerror="this.src='{{ asset('images/fire-hydrant.png') }}'"
                  alt="{{ $svc->title }}"
                  class="w-full h-full object-cover group-hover:scale-108 transition-transform duration-700 ease-out">

                <div class="absolute top-4 left-4">
                  <span
                    class="{{ $badgeBg }} text-[11px] font-extrabold px-3 py-1 rounded-full shadow-lg uppercase tracking-wider flex items-center gap-1.5">
                    <i class="{{ $svc->icon ?: ($cat?->icon ?: 'fa-solid fa-cube') }}"></i> 
                    <span>{{ $catName }}</span>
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
                    {{ $svc->subtitle ?: $svc->card_description }}
                  </p>
                </div>

                <div class="mt-6 pt-5 border-t border-slate-100 flex items-center justify-between gap-2">
                  <a href="{{ $detailUrl }}"
                    class="inline-flex items-center gap-1.5 text-xs font-extrabold text-teal-700 hover:text-amber-600 transition uppercase tracking-wider group-hover:translate-x-1 duration-200">
                    <span>{{ ui_trans('btn_read_more', 'Read More') }}</span> 
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                  </a>
                  <button onclick="openRfqModal('{{ addslashes($svc->rfq_name ?: $svc->title) }}')"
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
        @if($consultationEnabled)
          @php
            $cBadgeText = $consultationSec ? $consultationSec->getSetting('badge_text') : 'Direct Engineering Consultation Desk';
            $cBadgeIcon = $consultationSec ? $consultationSec->getSetting('badge_icon') : 'fa-solid fa-headset';
            $cTitle = $consultationSec ? $consultationSec->title : 'Need Custom Drawings or Immediate RFQ Estimation?';
            $cSubtitle = $consultationSec ? $consultationSec->subtitle : 'Our engineering cell in Indore reviews blueprints (.dwg, .step, .pdf) for rolling shutters, certified fire doors, pressure vessels, and specialized piping networks with direct factory quotations.';
            $cRfqText = $consultationSec ? $consultationSec->getSetting('rfq_btn_text') : 'Request Fast Quote';
            $cPhone = $consultationSec ? $consultationSec->getSetting('phone') : setting('phone', '+91 93024 55550');
            $cWhatsapp = $consultationSec ? $consultationSec->getSetting('whatsapp') : setting('whatsapp', '+919302455550');
            $hasConsultationContent = !empty(trim($cBadgeText ?? '')) || !empty(trim($cTitle ?? '')) || !empty(trim($cSubtitle ?? '')) || !empty(trim($cRfqText ?? '')) || !empty(trim($cPhone ?? '')) || !empty(trim($cWhatsapp ?? ''));
          @endphp

          @if($hasConsultationContent)
            <div
              class="mt-16 bg-gradient-to-r from-[#041122] via-[#091b33] to-[#041122] text-white rounded-3xl p-8 sm:p-12 border border-slate-800 shadow-[0_20px_60px_rgba(0,0,0,0.4)] relative overflow-hidden flex flex-col lg:flex-row items-center justify-between gap-8">
              <div class="absolute -right-20 -bottom-20 w-96 h-96 bg-teal-500/15 rounded-full blur-3xl pointer-events-none"></div>
              <div class="absolute -left-20 -top-20 w-80 h-80 bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>

              <div class="space-y-3 text-center lg:text-left relative z-10 max-w-2xl">
                @if(!empty(trim($cBadgeText ?? '')))
                  <div
                    class="inline-flex items-center gap-2 bg-amber-400/15 border border-amber-400/30 text-amber-300 text-[11px] font-extrabold px-3 py-1 rounded-full uppercase tracking-wider">
                    @if(!empty($cBadgeIcon))
                      <i class="{{ $cBadgeIcon }} text-amber-400"></i>
                    @endif
                    <span>{{ $cBadgeText }}</span>
                  </div>
                @endif
                @if(!empty(trim($cTitle ?? '')))
                  <h4 class="text-2xl sm:text-4xl font-black text-white tracking-tight leading-snug">
                    {{ $cTitle }}
                  </h4>
                @endif
                @if(!empty(trim($cSubtitle ?? '')))
                  <p class="text-xs sm:text-sm text-slate-300 leading-relaxed max-w-xl">
                    {{ $cSubtitle }}
                  </p>
                @endif
              </div>

              <div class="flex flex-wrap items-center justify-center gap-3 relative z-10">
                @if(!empty(trim($cRfqText ?? '')))
                  <button onclick="openRfqModal('Custom Engineering Requirement')"
                    class="bg-amber-500 hover:bg-amber-400 text-slate-950 font-black text-xs uppercase px-7 py-4 rounded-xl transition shadow-xl shadow-amber-500/25 flex items-center gap-2 group">
                    <span>{{ $cRfqText }}</span> 
                    <i class="fa-solid fa-arrow-right group-hover:translate-x-0.5 transition-transform"></i>
                  </button>
                @endif
                @if(!empty(trim($cPhone ?? '')))
                  <a href="tel:{{ preg_replace('/[^0-9+]/', '', $cPhone) }}"
                    class="border border-slate-700 bg-slate-800/80 hover:border-teal-400 hover:bg-slate-800 text-white text-xs font-extrabold uppercase px-6 py-4 rounded-xl transition flex items-center gap-2">
                    <i class="fa-solid fa-phone text-amber-400"></i> {{ $cPhone }}
                  </a>
                @endif
                @if(!empty(trim($cWhatsapp ?? '')))
                  <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $cWhatsapp) }}?text=Hello%20Metal%20Plus%20India%2C%20I%20am%20interested%20in%20an%20engineering%20quotation."
                    target="_blank" rel="noopener noreferrer"
                    class="border border-emerald-600/60 bg-emerald-950/60 hover:bg-emerald-900/80 text-emerald-300 text-xs font-extrabold uppercase px-5 py-4 rounded-xl transition flex items-center gap-2">
                    <i class="fa-brands fa-whatsapp text-emerald-400 text-base"></i> WhatsApp
                  </a>
                @endif
              </div>
            </div>
          @endif
        @endif

      </div>
    </section>
  @elseif($consultationEnabled)
    <!-- High-Impact Engineering Consultation Command Strip (Standalone Container when Services is Disabled) -->
    @php
      $cBadgeText = $consultationSec ? $consultationSec->getSetting('badge_text') : 'Direct Engineering Consultation Desk';
      $cBadgeIcon = $consultationSec ? $consultationSec->getSetting('badge_icon') : 'fa-solid fa-headset';
      $cTitle = $consultationSec ? $consultationSec->title : 'Need Custom Drawings or Immediate RFQ Estimation?';
      $cSubtitle = $consultationSec ? $consultationSec->subtitle : 'Our engineering cell in Indore reviews blueprints (.dwg, .step, .pdf) for rolling shutters, certified fire doors, pressure vessels, and specialized piping networks with direct factory quotations.';
      $cRfqText = $consultationSec ? $consultationSec->getSetting('rfq_btn_text') : 'Request Fast Quote';
      $cPhone = $consultationSec ? $consultationSec->getSetting('phone') : setting('phone', '+91 93024 55550');
      $cWhatsapp = $consultationSec ? $consultationSec->getSetting('whatsapp') : setting('whatsapp', '+919302455550');
      $hasConsultationContent = !empty(trim($cBadgeText ?? '')) || !empty(trim($cTitle ?? '')) || !empty(trim($cSubtitle ?? '')) || !empty(trim($cRfqText ?? '')) || !empty(trim($cPhone ?? '')) || !empty(trim($cWhatsapp ?? ''));
    @endphp

    @if($hasConsultationContent)
      <section id="consultation"
        class="py-16 bg-gradient-to-b from-slate-900 via-slate-950 to-slate-900 text-white relative z-20 overflow-hidden border-y border-slate-800 shadow-2xl">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 relative z-10">
          <div
            class="bg-gradient-to-r from-[#041122] via-[#091b33] to-[#041122] text-white rounded-3xl p-8 sm:p-12 border border-slate-800 shadow-[0_20px_60px_rgba(0,0,0,0.4)] relative overflow-hidden flex flex-col lg:flex-row items-center justify-between gap-8">
            <div class="absolute -right-20 -bottom-20 w-96 h-96 bg-teal-500/15 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -left-20 -top-20 w-80 h-80 bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>

            <div class="space-y-3 text-center lg:text-left relative z-10 max-w-2xl">
              @if(!empty(trim($cBadgeText ?? '')))
                <div
                  class="inline-flex items-center gap-2 bg-amber-400/15 border border-amber-400/30 text-amber-300 text-[11px] font-extrabold px-3 py-1 rounded-full uppercase tracking-wider">
                  @if(!empty($cBadgeIcon))
                    <i class="{{ $cBadgeIcon }} text-amber-400"></i>
                  @endif
                  <span>{{ $cBadgeText }}</span>
                </div>
              @endif
              @if(!empty(trim($cTitle ?? '')))
                <h4 class="text-2xl sm:text-4xl font-black text-white tracking-tight leading-snug">
                  {{ $cTitle }}
                </h4>
              @endif
              @if(!empty(trim($cSubtitle ?? '')))
                <p class="text-xs sm:text-sm text-slate-300 leading-relaxed max-w-xl">
                  {{ $cSubtitle }}
                </p>
              @endif
            </div>

            <div class="flex flex-wrap items-center justify-center gap-3 relative z-10">
              @if(!empty(trim($cRfqText ?? '')))
                <button onclick="openRfqModal('Custom Engineering Requirement')"
                  class="bg-amber-500 hover:bg-amber-400 text-slate-950 font-black text-xs uppercase px-7 py-4 rounded-xl transition shadow-xl shadow-amber-500/25 flex items-center gap-2 group">
                  <span>{{ $cRfqText }}</span> 
                  <i class="fa-solid fa-arrow-right group-hover:translate-x-0.5 transition-transform"></i>
                </button>
              @endif
              @if(!empty(trim($cPhone ?? '')))
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $cPhone) }}"
                  class="border border-slate-700 bg-slate-800/80 hover:border-teal-400 hover:bg-slate-800 text-white text-xs font-extrabold uppercase px-6 py-4 rounded-xl transition flex items-center gap-2">
                  <i class="fa-solid fa-phone text-amber-400"></i> {{ $cPhone }}
                </a>
              @endif
              @if(!empty(trim($cWhatsapp ?? '')))
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $cWhatsapp) }}?text=Hello%20Metal%20Plus%20India%2C%20I%20am%20interested%20in%20an%20engineering%20quotation."
                  target="_blank" rel="noopener noreferrer"
                  class="border border-emerald-600/60 bg-emerald-950/60 hover:bg-emerald-900/80 text-emerald-300 text-xs font-extrabold uppercase px-5 py-4 rounded-xl transition flex items-center gap-2">
                  <i class="fa-brands fa-whatsapp text-emerald-400 text-base"></i> WhatsApp
                </a>
              @endif
            </div>
          </div>
        </div>
      </section>
    @endif
  @endif

  <!-- ===================================================================
       ABOUT SECTION
       =================================================================== -->
  @if($aboutIntroEnabled)
    @php
      $aBadge = $aboutIntroSec ? $aboutIntroSec->subtitle : 'About Metal Plus India';
      $aTitle = $aboutIntroSec ? $aboutIntroSec->title : 'Your Trusted Partner in Engineered Metal Solutions';
      $aContent = $aboutIntroSec ? $aboutIntroSec->content : 'Metal Plus India has built an industrial reputation for manufacturing excellence, integrating advanced CNC machinery, specialized stamping presses, and rigorous laboratory quality checks.';
      $features = $aboutIntroSec ? $aboutIntroSec->getSetting('features') : null;
      if ($features === null) {
        $features = [
          ['title' => 'Ultra-Tight Tolerances', 'description' => 'Accuracy up to microns with automated CMM verification.', 'accent_color' => 'teal'],
          ['title' => 'In-House Tool Room', 'description' => 'Rapid prototyping, die maintenance, and custom tooling.', 'accent_color' => 'amber'],
        ];
      }
      $pTitle = $aboutIntroSec ? $aboutIntroSec->getSetting('proposal_title') : 'Request a Custom Proposal';
      $pSubtitle = $aboutIntroSec ? $aboutIntroSec->getSetting('proposal_subtitle') : 'Send us your technical drawings (.dwg, .dxf, .step, .pdf) for instant quotation.';
      $pBtnText = $aboutIntroSec ? $aboutIntroSec->getSetting('proposal_button_text') : 'Send Inquiry';
    @endphp

    <section id="about" class="py-20 bg-white border-t border-slate-200">
      <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        
        <!-- Left Column: Story -->
        <div class="space-y-6">
          @if(!empty(trim($aBadge ?? '')))
            <span class="text-teal-700 font-bold uppercase tracking-widest text-xs">
              {{ $aBadge }}
            </span>
          @endif
          @if(!empty(trim($aTitle ?? '')))
            <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900">
              {{ $aTitle }}
            </h2>
          @endif
          @if(!empty(trim($aContent ?? '')))
            <p class="text-slate-600 leading-relaxed text-sm sm:text-base">
              {{ $aContent }}
            </p>
          @endif

          @if(!empty($features) && count($features) > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
              @foreach($features as $feat)
                @php
                  $fTitle = trim($feat['title'] ?? '');
                  $fDesc = trim($feat['description'] ?? '');
                  if (empty($fTitle) && empty($fDesc)) {
                    continue;
                  }
                  $featColor = $feat['accent_color'] ?? 'teal';
                  $borderClass = match($featColor) {
                    'amber' => 'border-amber-500',
                    'red' => 'border-red-600',
                    'cyan' => 'border-cyan-600',
                    default => 'border-teal-700',
                  };
                @endphp
                <div class="p-4 bg-slate-50 rounded-lg border-l-4 {{ $borderClass }}">
                  @if(!empty($fTitle))
                    <h4 class="font-bold text-slate-900 text-sm">{{ $fTitle }}</h4>
                  @endif
                  @if(!empty($fDesc))
                    <p class="text-xs text-slate-500 mt-1">{{ $fDesc }}</p>
                  @endif
                </div>
              @endforeach
            </div>
          @endif
        </div>

        <!-- Right Column: Interactive Proposal Request -->
        <div class="relative bg-slate-900 rounded-2xl p-8 text-white shadow-2xl">
          @if(!empty(trim($pTitle ?? '')))
            <h3 class="text-2xl font-bold mb-4">
              {{ $pTitle }}
            </h3>
          @endif
          @if(!empty(trim($pSubtitle ?? '')))
            <p class="text-xs text-slate-300 mb-6">
              {{ $pSubtitle }}
            </p>
          @endif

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
              {{ !empty(trim($pBtnText ?? '')) ? $pBtnText : 'Send Inquiry' }}
            </button>
          </form>
        </div>

      </div>
    </section>
  @endif

@endsection

@push('scripts')
  <script>
    // HERO VIDEO AUTOPLAY (DEFAULT SOUND ON WHEN PERMITTED, COMPLIANT POLICY FALLBACK + FIRST-INTERACTION UNLOCK)
    document.addEventListener('DOMContentLoaded', () => {
      const vid = document.getElementById('bgMotionVideo');
      const soundBtn = document.getElementById('heroVideoSoundToggle');
      const soundIconOn = document.getElementById('heroVideoSoundIconOn');
      const soundIconOff = document.getElementById('heroVideoSoundIconOff');
      const soundLabel = document.getElementById('heroVideoSoundLabel');
      const soundPrompt = document.getElementById('heroVideoSoundPrompt');

      function isAudioActive() {
        return Boolean(vid && !vid.muted && !vid.paused && vid.volume > 0);
      }

      function syncSoundButtonUi() {
        if (!soundBtn) return;
        const audioActive = isAudioActive();
        soundBtn.setAttribute('aria-pressed', audioActive ? 'true' : 'false');
        soundBtn.setAttribute('data-sound-state', audioActive ? 'unmuted' : 'muted');
        soundBtn.setAttribute('aria-label', audioActive ? 'Mute homepage video' : 'Turn sound on for homepage video');
        if (soundIconOn) {
          soundIconOn.classList.toggle('hidden', !audioActive);
        }
        if (soundIconOff) {
          soundIconOff.classList.toggle('hidden', audioActive);
        }
        if (soundLabel) {
          soundLabel.textContent = audioActive ? 'Sound On' : 'Sound Off';
        }
      }

      function hideSoundPrompt() {
        if (soundPrompt) {
          soundPrompt.classList.add('hidden');
        }
      }

      function showSoundPrompt() {
        if (soundPrompt) {
          soundPrompt.classList.remove('hidden');
        }
      }

      if (vid && !vid.dataset.heroAudioInitialized) {
        vid.dataset.heroAudioInitialized = 'true';

        let awaitingFirstInteraction = false;

        function detachFirstInteractionListeners() {
          awaitingFirstInteraction = false;
          document.removeEventListener('click', handleFirstInteraction, true);
          document.removeEventListener('keydown', handleFirstInteraction, true);
        }

        function enableAudiblePlayback() {
          vid.defaultMuted = false;
          vid.muted = false;
          vid.volume = 1.0;
          const p = vid.play();
          if (p !== undefined) {
            return p.then(() => {
              hideSoundPrompt();
              syncSoundButtonUi();
            }).catch(() => {
              vid.defaultMuted = true;
              vid.muted = true;
              syncSoundButtonUi();
            });
          }
          hideSoundPrompt();
          syncSoundButtonUi();
          return Promise.resolve();
        }

        function handleFirstInteraction(e) {
          if (!awaitingFirstInteraction) return;
          detachFirstInteractionListeners();
          // Let the toggle button click handler perform the unmute cleanly when clicked directly
          if (soundBtn && soundBtn.contains(e.target)) {
            return;
          }
          enableAudiblePlayback();
        }

        // Intended initial state: unmuted playback attempt on page load
        vid.defaultMuted = false;
        vid.muted = false;
        vid.volume = 1.0;

        const playPromise = vid.play();
        if (playPromise !== undefined) {
          playPromise
            .then(() => {
              hideSoundPrompt();
              syncSoundButtonUi();
            })
            .catch(() => {
              // Browser autoplay policy blocked audio: start muted cleanly and prompt visitor
              vid.defaultMuted = true;
              vid.muted = true;
              syncSoundButtonUi();
              showSoundPrompt();
              awaitingFirstInteraction = true;
              document.addEventListener('click', handleFirstInteraction, { capture: true, once: true });
              document.addEventListener('keydown', handleFirstInteraction, { capture: true, once: true });
              const fallbackPlay = vid.play();
              if (fallbackPlay !== undefined) {
                fallbackPlay.catch(() => {});
              }
            });
        } else {
          syncSoundButtonUi();
        }

        if (soundBtn) {
          soundBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            detachFirstInteractionListeners();
            hideSoundPrompt();
            if (vid.muted || vid.paused) {
              enableAudiblePlayback();
            } else {
              vid.defaultMuted = true;
              vid.muted = true;
              syncSoundButtonUi();
            }
          });
        }

        vid.addEventListener('volumechange', syncSoundButtonUi);
        vid.addEventListener('play', syncSoundButtonUi);
        vid.addEventListener('pause', syncSoundButtonUi);
      }

      // Initial filter apply: default to first category (or 'all' if none)
      @if($servicesEnabled)
        const urlParams = new URLSearchParams(window.location.search);
        const catParam = urlParams.get('category');
        const defaultCategory = '{{ $defaultCategorySlug ?? "all" }}';
        if (catParam && (document.getElementById('filter-btn-' + catParam) || catParam === 'all')) {
          filterServices(catParam);
        } else {
          filterServices(defaultCategory);
        }
      @endif
    });

    // INTERACTIVE SERVICES FILTER
    function filterServices(category) {
      const cards = document.querySelectorAll('.service-card');
      const buttons = document.querySelectorAll('.service-filter-btn');
      const emptyState = document.getElementById('services-empty-state');

      // Update active filter button styling
      buttons.forEach(btn => {
        btn.classList.remove('bg-slate-950', 'bg-teal-700', 'text-white', 'shadow-md', 'font-extrabold');
        btn.classList.add('text-slate-700', 'font-bold');
        const badge = btn.querySelector('.filter-badge');
        if (badge) {
          badge.classList.remove('bg-slate-800', 'text-teal-300');
          badge.classList.add('bg-slate-300/80', 'text-slate-800');
        }
        const icon = btn.querySelector('i');
        if (icon) {
          icon.classList.remove('text-teal-400');
          icon.classList.add('text-teal-600');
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
        const icon = activeBtn.querySelector('i');
        if (icon) {
          icon.classList.remove('text-teal-600');
          icon.classList.add('text-teal-400');
        }
      }

      // Filter cards smoothly and track matches
      let matchCount = 0;
      cards.forEach(card => {
        const cardCat = card.getAttribute('data-category');
        const cardCatId = card.getAttribute('data-category-id');
        if (category === 'all' || cardCat === category || cardCatId === String(category)) {
          card.style.display = 'flex';
          matchCount++;
        } else {
          card.style.display = 'none';
        }
      });

      if (emptyState) {
        emptyState.style.display = matchCount === 0 ? 'block' : 'none';
      }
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
