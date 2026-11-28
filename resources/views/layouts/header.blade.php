@php
    $categories = \App\Models\ServiceCategory::active()->with('activeServices')->get();
    $currentLocale = current_locale();
    $homeUrl = route('home', ['locale' => $currentLocale]);
@endphp

<!-- ================= NAVBAR ================= -->
<header class="bg-white/95 backdrop-blur-md sticky top-[37px] z-40 border-b border-slate-200 shadow-md" x-data="{ mobileOpen: false }">
  <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">

    @php
      $customLogo = setting('site_logo');
      $customLogoUrl = !empty($customLogo) ? media_url($customLogo) : null;
      $headerTitle = setting('header_title');
    @endphp
    <!-- Shield Logo & Brand -->
    <a href="{{ $homeUrl }}" class="flex items-center gap-3 group">
      @if(!empty($customLogoUrl))
        <img src="{{ $customLogoUrl }}" alt="{{ !empty($headerTitle) ? $headerTitle : setting('site_name', 'Metal Plus India') }}" class="h-11 sm:h-12 w-auto object-contain">
      @else
        <div class="h-11 w-11 sm:h-12 sm:w-12 flex items-center justify-center">
          <svg viewBox="0 0 100 100" class="w-full h-full drop-shadow">
            <defs>
              <linearGradient id="shieldGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#64748b" />
                <stop offset="100%" stop-color="#0f172a" />
              </linearGradient>
            </defs>
            <path d="M50 8 L84 22 V50 C84 72 50 92 50 92 C50 92 16 72 16 50 V22 Z" fill="none" stroke="url(#shieldGrad)"
              stroke-width="7" stroke-linejoin="round" />
            <path d="M50 24 V34 M45 29 H55" stroke="#334155" stroke-width="4.5" stroke-linecap="round" />
            <path d="M30 65 V38 L42 52 L50 42 L58 52 V65 M58 42 H68 C73 42 75 45 75 49 C75 54 71 56 66 56 H58"
              fill="none" stroke="#0f172a" stroke-width="5" stroke-linecap="round" stroke-linejoin="round" />
          </svg>
        </div>
      @endif

      @if(!empty(trim($headerTitle ?? '')))
        <div>
          <span class="block text-xl sm:text-2xl font-black tracking-tight text-slate-950 group-hover:text-teal-700 transition">
            {{ $headerTitle }}
          </span>
        </div>
      @endif
    </a>

    <!-- Menu Navigation matching metalplusindia.com -->
    <nav class="hidden lg:flex items-center gap-8 font-semibold text-base text-slate-700">
      <a href="{{ $homeUrl }}#home" id="nav-home" class="hover:text-teal-700 transition {{ request()->routeIs('home') ? 'text-teal-700' : '' }}">
        {{ ui_trans('nav_home', 'Home') }}
      </a>
      <a href="{{ route('about', ['locale' => $currentLocale]) }}" id="nav-about" class="hover:text-teal-700 transition {{ request()->routeIs('about') ? 'text-teal-700' : '' }}">
        {{ ui_trans('nav_about', 'About Us') }}
      </a>

      <!-- OUR SERVICES MEGA DROPDOWN (Reference metalplusindia.com) -->
      <div class="relative group py-2">
        <a href="{{ route('services.index', ['locale' => $currentLocale]) }}" id="nav-products"
          class="hover:text-teal-700 transition flex items-center gap-1.5 cursor-pointer {{ request()->routeIs('services.*') ? 'text-teal-700 font-bold' : '' }}">
          <span>{{ ui_trans('nav_services', 'Our Services') }}</span> 
          <i class="fa-solid fa-chevron-down text-[10px] text-slate-400 group-hover:text-teal-700 transition duration-200 group-hover:rotate-180"></i>
        </a>
        <!-- Dropdown Menu -->
        <div
          class="absolute right-0 top-full pt-2 w-80 opacity-0 pointer-events-none group-hover:opacity-100 group-hover:pointer-events-auto transition-all duration-200 z-50">
          <div class="bg-white rounded-xl shadow-2xl border border-slate-200/80 p-3 space-y-1">
            <div class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 px-3 py-1">
              {{ ui_trans('services_dropdown_heading', 'Services from metalplusindia.com') }}
            </div>
            
            @foreach($categories as $cat)
              <a href="{{ route('services.category', ['locale' => $currentLocale, 'category' => $cat->slug]) }}"
                class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-teal-50 transition text-slate-700 hover:text-teal-800 text-xs font-semibold">
                <i class="{{ $cat->icon ?? 'fa-solid fa-cube' }} text-teal-600 w-4"></i>
                <span>{{ $cat->name }}</span>
              </a>
            @endforeach

            <div class="border-t border-slate-100 my-1 pt-1.5 px-3">
              <a href="{{ route('services.index', ['locale' => $currentLocale]) }}"
                class="flex items-center justify-between text-[11px] font-bold text-teal-700 hover:text-teal-900 transition">
                <span>{{ ui_trans('explore_all_services', 'Explore All Divisions & Specs') }}</span> 
                <i class="fa-solid fa-arrow-right text-[10px]"></i>
              </a>
            </div>
          </div>
        </div>
      </div>

      <a href="{{ route('gallery', ['locale' => $currentLocale]) }}" id="nav-gallery" class="hover:text-teal-700 transition {{ request()->routeIs('gallery') ? 'text-teal-700' : '' }}">
        {{ ui_trans('nav_gallery', 'Gallery') }}
      </a>
      <a href="{{ route('clients', ['locale' => $currentLocale]) }}" id="nav-clients" class="hover:text-teal-700 transition {{ request()->routeIs('clients') ? 'text-teal-700' : '' }}">
        {{ ui_trans('nav_clients', 'Clients') }}
      </a>
      <a href="{{ route('contact', ['locale' => $currentLocale]) }}" id="nav-contact" class="hover:text-teal-700 transition {{ request()->routeIs('contact') ? 'text-teal-700' : '' }}">
        {{ ui_trans('nav_contact', 'Contact Us') }}
      </a>
    </nav>

    <!-- CTA & Mobile Toggle -->
    <div class="flex items-center gap-3">
      <button onclick="openRfqModal()" id="btn-quote"
        class="bg-teal-700 hover:bg-teal-800 text-white px-4 sm:px-5 py-2.5 rounded font-bold text-xs uppercase tracking-wider transition shadow flex items-center gap-2">
        <span>{{ ui_trans('btn_quote', 'REQUEST A QUOTE') }}</span> <i class="fa-solid fa-arrow-right"></i>
      </button>

      <!-- Mobile Hamburger Button -->
      <button @click="mobileOpen = !mobileOpen" type="button" class="lg:hidden p-2 text-slate-700 hover:text-teal-700 focus:outline-none" aria-label="Toggle navigation">
        <i class="fa-solid text-xl" :class="mobileOpen ? 'fa-xmark' : 'fa-bars'"></i>
      </button>
    </div>

  </div>

  <!-- Mobile Drawer Menu -->
  <div x-show="mobileOpen" 
       x-transition:enter="transition ease-out duration-200"
       x-transition:enter-start="opacity-0 -translate-y-4"
       x-transition:enter-end="opacity-100 translate-y-0"
       x-transition:leave="transition ease-in duration-150"
       x-transition:leave-start="opacity-100 translate-y-0"
       x-transition:leave-end="opacity-0 -translate-y-4"
       class="lg:hidden bg-white border-b border-slate-200 px-4 py-4 space-y-3 shadow-xl"
       style="display: none;">
    <a href="{{ $homeUrl }}#home" @click="mobileOpen = false" class="block py-2 text-sm font-semibold text-slate-800 hover:text-teal-700 border-b border-slate-100">
      {{ ui_trans('nav_home', 'Home') }}
    </a>
    <a href="{{ route('about', ['locale' => $currentLocale]) }}" @click="mobileOpen = false" class="block py-2 text-sm font-semibold text-slate-800 hover:text-teal-700 border-b border-slate-100">
      {{ ui_trans('nav_about', 'About Us') }}
    </a>
    <div class="py-2 border-b border-slate-100">
      <span class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">{{ ui_trans('nav_services', 'Our Services') }}</span>
      <div class="grid grid-cols-1 gap-2 pl-2">
        @foreach($categories as $cat)
          <a href="{{ route('services.category', ['locale' => $currentLocale, 'category' => $cat->slug]) }}" @click="mobileOpen = false" class="text-xs text-slate-700 hover:text-teal-700 py-1 flex items-center gap-2">
            <i class="{{ $cat->icon ?? 'fa-solid fa-cube' }} text-teal-600 text-[10px]"></i> {{ $cat->name }}
          </a>
        @endforeach
      </div>
    </div>
    <a href="{{ route('gallery', ['locale' => $currentLocale]) }}" @click="mobileOpen = false" class="block py-2 text-sm font-semibold text-slate-800 hover:text-teal-700 border-b border-slate-100">
      {{ ui_trans('nav_gallery', 'Gallery') }}
    </a>
    <a href="{{ route('clients', ['locale' => $currentLocale]) }}" @click="mobileOpen = false" class="block py-2 text-sm font-semibold text-slate-800 hover:text-teal-700 border-b border-slate-100">
      {{ ui_trans('nav_clients', 'Clients') }}
    </a>
    <a href="{{ route('contact', ['locale' => $currentLocale]) }}" @click="mobileOpen = false" class="block py-2 text-sm font-semibold text-slate-800 hover:text-teal-700">
      {{ ui_trans('nav_contact', 'Contact Us') }}
    </a>
  </div>
</header>
