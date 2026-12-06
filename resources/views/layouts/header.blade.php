@php
    $categories = \App\Models\ServiceCategory::active()->with('activeServices')->get();
    $currentLocale = current_locale();
    $homeUrl = route('home', ['locale' => $currentLocale]);
    $activeLangs = active_languages();
    $visibleLangs = $activeLangs->take(4);
    $dropdownLangs = $activeLangs->slice(4);
    $isDropdownLangActive = $dropdownLangs->contains(fn ($l) => $l->code === $currentLocale);
    $whatsapp = setting('whatsapp', '+919302455550');
    $cleanWhatsApp = preg_replace('/[^0-9]/', '', $whatsapp);
@endphp

<!-- ================= NAVBAR ================= -->
<header id="site-header" class="bg-white/95 backdrop-blur-md sticky top-0 z-40 border-b border-slate-200 shadow-md" x-data="{ mobileOpen: false, langDropdownOpen: false }">
  <div class="max-w-7xl mx-auto px-2.5 sm:px-4 py-0 flex items-center justify-between gap-2 sm:gap-3 lg:gap-4">

    @php
      $customLogo = setting('site_logo');
      $customLogoUrl = !empty($customLogo) ? media_url($customLogo) : null;
      $headerTitle = setting('header_title');
    @endphp
    <!-- 1. Logo & Branding -->
    <a href="{{ $homeUrl }}" class="flex items-center gap-2 sm:gap-3 group shrink-0 min-w-0">
      @if(!empty($customLogoUrl))
        <img src="{{ $customLogoUrl }}" alt="{{ !empty($headerTitle) ? $headerTitle : setting('site_name', 'Metal Plus India') }}" class="h-9 sm:h-11 lg:h-12 w-auto max-w-[96px] sm:max-w-[180px] object-contain">
      @else
        <div class="h-9 w-9 sm:h-11 sm:w-11 lg:h-12 lg:w-12 flex items-center justify-center shrink-0">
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
        <div class="min-w-0">
          <span class="block text-xl sm:text-2xl font-black tracking-tight text-slate-950 group-hover:text-teal-700 transition truncate max-w-[110px] sm:max-w-none">
            {{ $headerTitle }}
          </span>
        </div>
      @endif
    </a>

    @php
      $navBaseClass = 'px-2.5 xl:px-3 py-1.5 rounded-lg transition-all duration-200 whitespace-nowrap';
      $navActiveClass = 'bg-teal-600 text-white shadow-sm hover:bg-teal-700 hover:text-white';
      $navInactiveClass = 'text-slate-700 hover:bg-teal-50 hover:text-teal-700';
      $servicesActive = request()->routeIs('services.*');
    @endphp

    <!-- 2. Main Navigation -->
    <nav class="hidden lg:flex items-center gap-1 xl:gap-2 font-semibold text-sm xl:text-[15px] text-slate-700 whitespace-nowrap">
      <a href="{{ $homeUrl }}#home" id="nav-home"
         class="{{ $navBaseClass }} {{ request()->routeIs('home') ? $navActiveClass : $navInactiveClass }}">
        {{ ui_trans('nav_home', 'Home') }}
      </a>
      <a href="{{ route('about', ['locale' => $currentLocale]) }}" id="nav-about"
         class="{{ $navBaseClass }} {{ request()->routeIs('about') ? $navActiveClass : $navInactiveClass }}">
        {{ ui_trans('nav_about', 'About Us') }}
      </a>

      <!-- OUR SERVICES MEGA DROPDOWN (Reference metalplusindia.com) -->
      <div class="relative group py-1.5">
        <a href="{{ route('services.index', ['locale' => $currentLocale]) }}" id="nav-products"
          class="{{ $navBaseClass }} flex items-center gap-1.5 cursor-pointer {{ $servicesActive ? $navActiveClass . ' font-bold' : $navInactiveClass }}">
          <span>{{ ui_trans('nav_services', 'Our Services') }}</span> 
          <i class="fa-solid fa-chevron-down text-[10px] transition duration-200 group-hover:rotate-180 {{ $servicesActive ? 'text-white/90' : 'text-slate-400 group-hover:text-teal-700' }}"></i>
        </a>
        <!-- Dropdown Menu -->
        <div
          class="absolute right-0 top-full pt-2 w-80 opacity-0 pointer-events-none group-hover:opacity-100 group-hover:pointer-events-auto transition-all duration-200 z-50">
          <div class="bg-white rounded-xl shadow-2xl border border-slate-200/80 p-3 space-y-1">
            <div class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 px-3 py-1">
              {{ ui_trans('services_dropdown_heading', 'Services from metalplusindia.com') }}
            </div>
            
            @foreach($categories as $cat)
              @php
                $isCatActive = request()->routeIs('services.category') && request()->route('category') === $cat->slug;
              @endphp
              <a href="{{ route('services.category', ['locale' => $currentLocale, 'category' => $cat->slug]) }}"
                class="flex items-center gap-3 px-3 py-2 rounded-lg transition-all duration-150 text-xs {{ $isCatActive ? 'bg-teal-600 text-white font-bold shadow-sm' : 'text-slate-700 hover:bg-teal-50 hover:text-teal-800 font-semibold' }}">
                <i class="{{ $cat->icon ?? 'fa-solid fa-cube' }} w-4 {{ $isCatActive ? 'text-white' : 'text-teal-600' }}"></i>
                <span>{{ $cat->name }}</span>
              </a>
            @endforeach

            <div class="border-t border-slate-100 my-1 pt-1.5 px-1">
              <a href="{{ route('services.index', ['locale' => $currentLocale]) }}"
                class="flex items-center justify-between px-2 py-1.5 rounded-lg text-[11px] font-bold transition-all duration-150 {{ request()->routeIs('services.index') ? 'bg-teal-600 text-white' : 'text-teal-700 hover:bg-teal-50 hover:text-teal-900' }}">
                <span>{{ ui_trans('explore_all_services', 'Explore All Divisions & Specs') }}</span> 
                <i class="fa-solid fa-arrow-right text-[10px]"></i>
              </a>
            </div>
          </div>
        </div>
      </div>

      <a href="{{ route('gallery', ['locale' => $currentLocale]) }}" id="nav-gallery"
         class="{{ $navBaseClass }} {{ request()->routeIs('gallery') ? $navActiveClass : $navInactiveClass }}">
        {{ ui_trans('nav_gallery', 'Gallery') }}
      </a>
      <a href="{{ route('clients', ['locale' => $currentLocale]) }}" id="nav-clients"
         class="{{ $navBaseClass }} {{ request()->routeIs('clients') ? $navActiveClass : $navInactiveClass }}">
        {{ ui_trans('nav_clients', 'Clients') }}
      </a>
      <a href="{{ route('contact', ['locale' => $currentLocale]) }}" id="nav-contact"
         class="{{ $navBaseClass }} {{ request()->routeIs('contact') ? $navActiveClass : $navInactiveClass }}">
        {{ ui_trans('nav_contact', 'Contact Us') }}
      </a>
    </nav>

    <!-- 3. Language Navigation -> 4. Social Media Icons -> Mobile Toggle -->
    <div class="flex items-center gap-1.5 sm:gap-2.5 lg:gap-3 shrink-0">

      <!-- Language Navigation (First 4 direct + remaining in dropdown) -->
      @if($activeLangs->isNotEmpty())
        <div id="header-lang-nav" class="relative flex items-center bg-slate-100 border border-slate-200 rounded-lg p-0.5" @click.outside="langDropdownOpen = false" @keydown.escape.window="langDropdownOpen = false">
          <div class="flex items-center gap-0.5">
            @foreach($visibleLangs as $lang)
              @php
                $isActive = ($currentLocale === $lang->code);
              @endphp
              <a href="{{ localized_url($lang->code) }}"
                 id="lang-btn-{{ $lang->code }}"
                 title="{{ $lang->name }}"
                 class="lang-pill px-1.5 sm:px-2 py-1 text-[11px] sm:text-xs font-bold rounded-md transition whitespace-nowrap {{ $isActive ? 'bg-teal-600 text-white shadow-sm' : 'text-slate-700 hover:bg-white hover:text-teal-700' }}">
                {{ strtoupper($lang->code) }}
              </a>
            @endforeach
          </div>

          @if($dropdownLangs->isNotEmpty())
            <button
              type="button"
              id="lang-dropdown-toggle"
              @click="langDropdownOpen = !langDropdownOpen"
              :aria-expanded="langDropdownOpen.toString()"
              aria-haspopup="true"
              aria-label="More languages"
              class="ml-0.5 px-1.5 py-1 rounded-md text-[11px] sm:text-xs font-bold transition flex items-center gap-1 {{ $isDropdownLangActive ? 'bg-teal-600 text-white shadow-sm' : 'text-slate-600 hover:bg-white hover:text-teal-700' }}">
              @if($isDropdownLangActive)
                <span>{{ strtoupper($currentLocale) }}</span>
              @endif
              <i class="fa-solid fa-chevron-down text-[9px] transition-transform duration-200" :class="langDropdownOpen ? 'rotate-180' : ''"></i>
            </button>

            <div
              id="lang-dropdown-menu"
              x-show="langDropdownOpen"
              x-transition:enter="transition ease-out duration-150"
              x-transition:enter-start="opacity-0 scale-95"
              x-transition:enter-end="opacity-100 scale-100"
              x-transition:leave="transition ease-in duration-100"
              x-transition:leave-start="opacity-100 scale-100"
              x-transition:leave-end="opacity-0 scale-95"
              class="absolute ltr:right-0 rtl:left-0 top-full mt-2 w-44 bg-white rounded-xl shadow-xl border border-slate-200 py-1.5 z-50"
              style="display: none;">
              @foreach($dropdownLangs as $lang)
                @php
                  $isActive = ($currentLocale === $lang->code);
                @endphp
                <a href="{{ localized_url($lang->code) }}"
                   id="lang-btn-{{ $lang->code }}"
                   @click="langDropdownOpen = false"
                   class="flex items-center justify-between px-3 py-2 text-xs transition {{ $isActive ? 'bg-teal-50 text-teal-700 font-bold' : 'text-slate-700 hover:bg-slate-50 hover:text-teal-700 font-medium' }}">
                  <span>{{ $lang->native_name ?: $lang->name }}</span>
                  <span class="px-1.5 py-0.5 rounded text-[10px] font-bold uppercase {{ $isActive ? 'bg-teal-600 text-white' : 'bg-slate-100 text-slate-600' }}">
                    {{ strtoupper($lang->code) }}
                  </span>
                </a>
              @endforeach
            </div>
          @endif
        </div>
      @endif

      @php
        $headerSocials = [
          [
            'url' => 'https://www.linkedin.com/company/metalplusindia',
            'label' => 'LinkedIn',
            'icon' => 'fa-brands fa-linkedin',
            'style' => 'text-slate-700 hover:text-teal-700 hover:bg-teal-50',
          ],
          [
            'url' => 'https://www.facebook.com/metalplusindia',
            'label' => 'Facebook',
            'icon' => 'fa-brands fa-facebook',
            'style' => 'text-slate-700 hover:text-teal-700 hover:bg-teal-50',
          ],
          [
            'url' => 'https://wa.me/' . $cleanWhatsApp . '?text=Hello%20Metal%20Plus%20India%2C%20I%20am%20interested%20in%20an%20engineering%20quotation.',
            'label' => 'WhatsApp',
            'icon' => 'fa-brands fa-whatsapp',
            'style' => 'text-emerald-600 hover:text-emerald-700 hover:bg-emerald-50',
          ],
        ];
      @endphp

      <!-- Social Media Icons (Positioned immediately AFTER Language Navigation) -->
      <div id="header-social-links" class="flex items-center gap-1 sm:gap-1.5 pl-1 sm:pl-2 border-l border-slate-200 shrink-0">
        @foreach($headerSocials as $social)
          <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $social['label'] }}" title="{{ $social['label'] }}"
             class="w-8 h-8 sm:w-9 sm:h-9 inline-flex items-center justify-center rounded-full bg-slate-100/80 text-[20px] sm:text-[21px] leading-none transition-all duration-200 hover:scale-105 {{ $social['style'] }}">
            <i class="{{ $social['icon'] }}" aria-hidden="true"></i>
          </a>
        @endforeach
      </div>

      <!-- Mobile Hamburger Button -->
      <button @click="mobileOpen = !mobileOpen" type="button" class="lg:hidden p-1.5 sm:p-2 text-slate-700 hover:text-teal-700 focus:outline-none shrink-0" aria-label="Toggle navigation">
        <i class="fa-solid text-lg sm:text-xl" :class="mobileOpen ? 'fa-xmark' : 'fa-bars'"></i>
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
    @php
      $mobileBaseClass = 'block px-3 py-2 rounded-lg text-sm font-semibold transition-all duration-150';
      $mobileActiveClass = 'bg-teal-600 text-white font-bold shadow-sm';
      $mobileInactiveClass = 'text-slate-800 hover:bg-teal-50 hover:text-teal-700';
    @endphp
    <a href="{{ $homeUrl }}#home" @click="mobileOpen = false"
       class="{{ $mobileBaseClass }} {{ request()->routeIs('home') ? $mobileActiveClass : $mobileInactiveClass }}">
      {{ ui_trans('nav_home', 'Home') }}
    </a>
    <a href="{{ route('about', ['locale' => $currentLocale]) }}" @click="mobileOpen = false"
       class="{{ $mobileBaseClass }} {{ request()->routeIs('about') ? $mobileActiveClass : $mobileInactiveClass }}">
      {{ ui_trans('nav_about', 'About Us') }}
    </a>
    <div class="py-2 border-y border-slate-100">
      <a href="{{ route('services.index', ['locale' => $currentLocale]) }}" @click="mobileOpen = false"
         class="{{ $mobileBaseClass }} mb-2 {{ $servicesActive ? $mobileActiveClass : 'text-slate-800 hover:bg-teal-50 hover:text-teal-700' }}">
        {{ ui_trans('nav_services', 'Our Services') }}
      </a>
      <div class="grid grid-cols-1 gap-1 pl-2">
        @foreach($categories as $cat)
          @php
            $isCatActive = request()->routeIs('services.category') && request()->route('category') === $cat->slug;
          @endphp
          <a href="{{ route('services.category', ['locale' => $currentLocale, 'category' => $cat->slug]) }}" @click="mobileOpen = false"
             class="px-3 py-1.5 rounded-lg text-xs flex items-center gap-2 transition-all duration-150 {{ $isCatActive ? 'bg-teal-600 text-white font-bold' : 'text-slate-700 hover:bg-teal-50 hover:text-teal-700' }}">
            <i class="{{ $cat->icon ?? 'fa-solid fa-cube' }} text-[10px] {{ $isCatActive ? 'text-white' : 'text-teal-600' }}"></i> {{ $cat->name }}
          </a>
        @endforeach
      </div>
    </div>
    <a href="{{ route('gallery', ['locale' => $currentLocale]) }}" @click="mobileOpen = false"
       class="{{ $mobileBaseClass }} {{ request()->routeIs('gallery') ? $mobileActiveClass : $mobileInactiveClass }}">
      {{ ui_trans('nav_gallery', 'Gallery') }}
    </a>
    <a href="{{ route('clients', ['locale' => $currentLocale]) }}" @click="mobileOpen = false"
       class="{{ $mobileBaseClass }} {{ request()->routeIs('clients') ? $mobileActiveClass : $mobileInactiveClass }}">
      {{ ui_trans('nav_clients', 'Clients') }}
    </a>
    <a href="{{ route('contact', ['locale' => $currentLocale]) }}" @click="mobileOpen = false"
       class="{{ $mobileBaseClass }} {{ request()->routeIs('contact') ? $mobileActiveClass : $mobileInactiveClass }}">
      {{ ui_trans('nav_contact', 'Contact Us') }}
    </a>
  </div>
</header>
