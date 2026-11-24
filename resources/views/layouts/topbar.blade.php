@php
    $currentLocale = current_locale();
    $activeLangs = active_languages();
    $phone = setting('phone', '+91 93024 55550');
    $email = setting('email', 'info@metalplusindia.com');
    $whatsapp = setting('whatsapp', '+919302455550');
    $cleanWhatsApp = preg_replace('/[^0-9]/', '', $whatsapp);
    $cleanPhone = preg_replace('/[^0-9+]/', '', $phone);
    $isoBadge = setting('iso_badge', 'ISO 9001:2015');
@endphp

<!-- ================= TOP BAR (With Horizontal Language Switcher) ================= -->
<div
  class="bg-gradient-to-r from-gray-900 via-gray-800 to-gray-900 text-slate-200 text-sm py-1 px-4 sm:px-6 border-b border-slate-700 sticky top-0 z-50 backdrop-blur-md">
  <div class="max-w-7xl mx-auto flex justify-between items-center py-0.5">

    <!-- Contact Info matching metalplusindia.com -->
    <div class="flex items-center gap-4 text-xs text-slate-300">
      <a href="tel:{{ $cleanPhone }}" class="hover:text-amber-400 transition flex items-center gap-1.5">
        <i class="fa-solid fa-phone text-amber-400"></i> {{ $phone }}
      </a>
      <a href="mailto:{{ $email }}" class="hidden sm:flex hover:text-amber-400 transition items-center gap-1.5">
        <i class="fa-solid fa-envelope text-amber-400"></i> {{ $email }}
      </a>
    </div>

    <!-- HORIZONTAL LANGUAGE BUTTONS & SOCIALS -->
    <div class="flex items-center gap-2">
      <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider hidden sm:flex items-center gap-1 mr-1">
        <i class="fa-solid fa-globe text-amber-400"></i> Language:
      </span>

      <div
        class="flex items-center bg-slate-800 border border-slate-600/80 rounded-lg p-0.5 sm:p-1 shadow-inner backdrop-blur-md">
        @foreach($activeLangs as $lang)
          @php
            $isActive = ($currentLocale === $lang->code);
            $label = match($lang->code) {
              'en' => 'EN',
              'hi' => 'हिन्दी',
              'de' => 'DE',
              'es' => 'ES',
              'ar' => 'العربية',
              default => strtoupper($lang->code),
            };
          @endphp
          <a href="{{ localized_url($lang->code) }}" 
             id="lang-btn-{{ $lang->code }}"
             class="lang-pill px-2 sm:px-3 py-1 text-xs sm:text-sm font-bold rounded-md transition {{ $isActive ? 'bg-teal-600 text-white shadow-sm' : 'text-slate-400 hover:text-white' }}">
            {{ $label }}
          </a>
        @endforeach
      </div>

      <a href="https://www.linkedin.com/company/metalplusindia" target="_blank" rel="noopener noreferrer" class="hover:text-amber-500 transition ml-2 hidden sm:inline"><i class="fa-brands fa-linkedin"></i></a>
      <a href="https://www.facebook.com/metalplusindia" target="_blank" rel="noopener noreferrer" class="hover:text-amber-500 transition hidden sm:inline"><i class="fa-brands fa-facebook"></i></a>
      <a href="https://wa.me/{{ $cleanWhatsApp }}?text=Hello%20Metal%20Plus%20India%2C%20I%20am%20interested%20in%20an%20engineering%20quotation." target="_blank" rel="noopener noreferrer" class="hover:text-amber-500 transition"><i class="fa-brands fa-whatsapp text-emerald-400"></i></a>
      <span class="hidden md:inline text-slate-600 mx-1">|</span>
      <span class="hidden md:inline text-amber-400 font-bold uppercase tracking-wider text-[11px]">
        {{ $isoBadge }}
      </span>
    </div>

  </div>
</div>
