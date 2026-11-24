@php
    $currentLocale = current_locale();
    $categories = \App\Models\ServiceCategory::active()->get();
    $phone = setting('phone', '+91 93024 55550');
    $email = setting('email', 'info@metalplusindia.com');
    $cleanPhone = preg_replace('/[^0-9+]/', '', $phone);
    $address = setting('office_address', 'Indore, Madhya Pradesh, India');
    $aboutText = setting('about_text', 'A premier destination for top-quality metal products, fire fighting solutions, certified fire doors, industrial rolling shutters, sliding gates, tanks, and pipelines.');
    $isoBadge = setting('iso_badge', 'ISO 9001:2015');
@endphp

<!-- FOOTER matching metalplusindia.com -->
<footer
  class="bg-gradient-to-r from-gray-900 via-gray-950 to-gray-900 text-slate-300 text-base pt-16 sm:pt-20 pb-12 border-t border-slate-700 backdrop-blur-md">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 lg:gap-12 mb-12">
    
    <!-- Column 1: Company Profile -->
    <div class="space-y-4">
      @php
        $footerLogo = setting('footer_logo') ?: setting('site_logo');
      @endphp
      @if(!empty($footerLogo))
        <img src="{{ media_url($footerLogo) }}" alt="{{ setting('site_name', 'METAL PLUS INDIA') }}" class="h-10 w-auto object-contain">
      @endif
      <span class="text-2xl font-bold text-white tracking-wider block">METAL PLUS INDIA</span>
      <p class="text-xs text-slate-400 leading-relaxed">
        {{ $aboutText }}
      </p>
      <div class="text-xs text-slate-400">
        <span class="text-amber-400 font-bold uppercase tracking-wider">{{ $isoBadge }}</span> Certified Company
      </div>
    </div>

    <!-- Column 2: Quick Navigation -->
    <div>
      <h4 class="text-white font-semibold mb-4 text-xs uppercase tracking-wider">{{ ui_trans('footer_quick_links', 'Quick Navigation') }}</h4>
      <ul class="space-y-2 text-xs">
        <li><a href="{{ route('home', ['locale' => $currentLocale]) }}#home" class="hover:text-white transition">{{ ui_trans('nav_home', 'Home') }}</a></li>
        <li><a href="{{ route('about', ['locale' => $currentLocale]) }}" class="hover:text-white transition">{{ ui_trans('nav_about', 'About Us') }}</a></li>
        <li><a href="{{ route('services.index', ['locale' => $currentLocale]) }}" class="hover:text-white transition">{{ ui_trans('nav_services', 'Our Services') }}</a></li>
        <li><a href="{{ route('gallery', ['locale' => $currentLocale]) }}" class="hover:text-white transition">{{ ui_trans('nav_gallery', 'Gallery') }}</a></li>
        <li><a href="{{ route('clients', ['locale' => $currentLocale]) }}" class="hover:text-white transition">{{ ui_trans('nav_clients', 'Clients') }}</a></li>
        <li><a href="{{ route('contact', ['locale' => $currentLocale]) }}" class="hover:text-white transition">{{ ui_trans('nav_contact', 'Contact Us') }}</a></li>
      </ul>
    </div>

    <!-- Column 3: Our Services -->
    <div>
      <h4 class="text-white font-semibold mb-4 text-xs uppercase tracking-wider">{{ ui_trans('nav_services', 'Our Services') }}</h4>
      <ul class="space-y-2 text-xs">
        @foreach($categories as $cat)
          <li>
            <a href="{{ route('services.category', ['locale' => $currentLocale, 'category' => $cat->slug]) }}" class="hover:text-white transition">
              {{ $cat->name }}
            </a>
          </li>
        @endforeach
      </ul>
    </div>

    <!-- Column 4: Corporate Office -->
    <div>
      <h4 class="text-white font-semibold mb-4 text-xs uppercase tracking-wider">{{ ui_trans('footer_corporate_office', 'Corporate Office') }}</h4>
      <p class="text-xs leading-relaxed text-slate-400">
        <strong class="text-slate-200">Metal Plus India</strong><br>
        {{ $address }}<br>
        <strong class="text-slate-200">Phone:</strong> <a href="tel:{{ $cleanPhone }}" class="hover:text-white transition">{{ $phone }}</a><br>
        <strong class="text-slate-200">Email:</strong> <a href="mailto:{{ $email }}" class="hover:text-white transition">{{ $email }}</a><br>
        <strong class="text-slate-200">Website:</strong> <a href="https://metalplusindia.com/" target="_blank" rel="noopener noreferrer" class="text-teal-400 hover:underline">metalplusindia.com</a>
      </p>
    </div>

  </div>

  <div
    class="max-w-7xl mx-auto px-4 sm:px-6 border-t border-slate-800 pt-6 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 gap-3">
    <div>&copy; {{ date('Y') }} Metal Plus India. All rights reserved.</div>
    <div>{{ setting('site_name', 'Metal Plus India') }} &bull; {{ $isoBadge }} Precision Engineering</div>
  </div>
</footer>
