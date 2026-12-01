@extends('layouts.app')

@section('seo')
  @include('components.seo', [
    'title' => ($serviceModel->meta_title ?: ($serviceModel->title . ' | ' . setting('site_name', 'Metal Plus India'))),
    'description' => ($serviceModel->meta_description ?: ($serviceModel->subtitle ?? $serviceModel->card_description)),
    'image' => $serviceModel->og_image ?: $serviceModel->image,
  ])
@endsection

@section('content')

  @php
    $catSlug = $serviceModel->category ? $serviceModel->category->slug : 'all';
    $catName = $serviceModel->category ? $serviceModel->category->name : 'Division';
    $catIcon = $serviceModel->category ? ($serviceModel->category->icon ?? 'fa-solid fa-cube') : 'fa-solid fa-cube';
    $currentLocale = current_locale();

    $phone = setting('phone', '+91 93024 55550');
    $email = setting('email', 'info@metalplusindia.com');
    $whatsapp = setting('whatsapp', '+919302455550');
    $cleanWhatsApp = preg_replace('/[^0-9]/', '', $whatsapp);
    $cleanPhone = preg_replace('/[^0-9+]/', '', $phone);
  @endphp

  <!-- ================= BREADCRUMBS & BACK BAR ================= -->
  <div class="bg-slate-100 border-b border-slate-200 py-3.5 px-4">
    <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-3 text-xs">

      <!-- Breadcrumb path -->
      <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-slate-500 font-medium">
        <a href="{{ route('home', ['locale' => $currentLocale]) }}" class="hover:text-teal-700 transition flex items-center gap-1">
          <i class="fa-solid fa-house text-slate-400"></i> {{ ui_trans('nav_home', 'Home') }}
        </a>
        <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
        <a href="{{ route('services.index', ['locale' => $currentLocale]) }}" class="hover:text-teal-700 transition">
          {{ ui_trans('nav_services', 'Services') }}
        </a>
        <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
        <a href="{{ route('services.category', ['locale' => $currentLocale, 'category' => $catSlug]) }}" class="text-slate-600 font-semibold hover:text-teal-700 transition">
          {{ $catName }}
        </a>
        <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
        <span class="text-teal-800 font-bold truncate max-w-xs">{{ $serviceModel->title }}</span>
      </nav>

      <!-- Back button -->
      <a href="{{ route('services.index', ['locale' => $currentLocale]) }}"
        class="inline-flex items-center gap-2 text-xs font-bold text-slate-700 hover:text-teal-700 bg-white hover:bg-slate-50 border border-slate-300 px-3.5 py-1.5 rounded-lg shadow-2xs transition">
        <i class="fa-solid fa-arrow-left text-[11px]"></i>
        <span>Back to All Services</span>
      </a>
    </div>
  </div>

  <!-- ================= SERVICE HERO BANNER ================= -->
  <section
    class="bg-gradient-to-b from-slate-900 via-slate-950 to-slate-900 text-white py-12 lg:py-16 relative overflow-hidden">
    <!-- Ambient glow decorative spots -->
    <div class="absolute -right-24 -top-24 w-96 h-96 bg-teal-500/15 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -left-24 -bottom-24 w-96 h-96 bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 relative z-10">
      <div class="max-w-3xl space-y-4">

        <!-- Category Badge -->
        <div class="inline-flex items-center gap-2">
          @php
            $badgeBg = $serviceModel->badge_color ?: ($serviceModel->category->badge_color ?? 'bg-teal-700');
          @endphp
          <span
            class="{{ $badgeBg }} border border-white/20 text-white text-xs font-extrabold px-3.5 py-1.5 rounded-full shadow flex items-center gap-2 uppercase tracking-wider">
            <i class="{{ $catIcon }}"></i>
            <span>{{ $catName }}</span>
          </span>
          <span
            class="bg-slate-800/80 border border-white/15 text-slate-300 text-xs font-mono font-bold px-3 py-1.5 rounded-full shadow">
            ISO 9001:2015
          </span>
        </div>

        <!-- Service Title -->
        <h1
          class="text-3xl sm:text-4xl lg:text-5xl font-black text-white tracking-tight leading-tight">
          {{ $serviceModel->title }}
        </h1>

        <!-- Subtitle -->
        <p class="text-slate-300 text-sm sm:text-base leading-relaxed max-w-2xl">
          {{ $serviceModel->subtitle ?? 'Engineered industrial solutions manufactured to exact specifications in Indore, Madhya Pradesh, India.' }}
        </p>

        <!-- CTA Buttons -->
        <div class="pt-2 flex flex-wrap items-center gap-3">
          <button onclick="openRfqModal('{{ addslashes($serviceModel->rfq_name ?? $serviceModel->title) }}')"
            class="bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-400 hover:to-amber-500 text-slate-950 font-black text-xs uppercase px-6 py-3.5 rounded-xl transition shadow-lg shadow-amber-500/25 flex items-center gap-2">
            <span>Request Custom RFQ</span> <i class="fa-solid fa-paper-plane text-[11px]"></i>
          </button>
          <a href="tel:{{ $cleanPhone }}"
            class="border border-slate-700 bg-slate-800/80 hover:border-teal-400 hover:bg-slate-800 text-white text-xs font-bold uppercase px-5 py-3.5 rounded-xl transition flex items-center gap-2">
            <i class="fa-solid fa-phone text-amber-400"></i> {{ $phone }}
          </a>
          <a href="https://wa.me/{{ $cleanWhatsApp }}?text=Hello%20Metal%20Plus%20India%2C%20I%20am%20interested%20in%20an%20engineering%20quotation%20for%20{{ urlencode($serviceModel->title) }}."
            target="_blank" rel="noopener noreferrer"
            class="border border-emerald-600/60 bg-emerald-950/60 hover:bg-emerald-900/80 text-emerald-300 text-xs font-bold uppercase px-5 py-3.5 rounded-xl transition flex items-center gap-2">
            <i class="fa-brands fa-whatsapp text-emerald-400 text-sm"></i> WhatsApp
          </a>
        </div>

      </div>
    </div>
  </section>

  <!-- ================= MAIN DETAIL CONTENT ================= -->
  <main class="max-w-7xl mx-auto px-4 py-12 lg:py-16">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">

      <!-- LEFT COLUMN: Image, Overview, Specs, Highlights (8 Cols) -->
      <div class="lg:col-span-8 space-y-10">

        <!-- Featured Media Container -->
        <div class="bg-white rounded-3xl overflow-hidden border border-slate-200/90 shadow-md">
          <div class="h-1.5 w-full bg-gradient-to-r from-teal-600 via-amber-400 to-teal-600"></div>
          <div class="relative h-80 sm:h-96 md:h-[420px] bg-slate-950 overflow-hidden">
            <img src="{{ media_url($serviceModel->image ?? 'images/fire-hydrant.png') }}"
              onerror="this.src='{{ asset('images/fire-hydrant.png') }}'"
              alt="{{ $serviceModel->title }}" 
              class="w-full h-full object-cover">

            <div class="absolute bottom-4 left-6 right-6 flex items-center justify-between text-xs text-white">
              <span class="font-bold text-amber-300 drop-shadow">
                {{ $serviceModel->image_caption ?? 'Turnkey Engineering & Manufacture' }}
              </span>
              <span class="bg-slate-950/80 border border-white/20 text-slate-300 px-3 py-1 rounded-full text-[11px] font-mono">
                Factory Certified
              </span>
            </div>
          </div>
        </div>

        <!-- Technical Overview Section -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-sm space-y-5">
          <div class="flex items-center gap-2.5 text-xs font-black text-teal-700 uppercase tracking-widest">
            <i class="fa-solid fa-layer-group text-sm"></i>
            <span>Engineering Overview</span>
          </div>

          <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
            Comprehensive Specification & Capabilities
          </h2>

          <div class="space-y-4 text-slate-600 text-sm sm:text-base leading-relaxed">
            @if(is_array($serviceModel->overview) && count($serviceModel->overview) > 0)
              @foreach($serviceModel->overview as $paragraph)
                <p>{!! $paragraph !!}</p>
              @endforeach
            @elseif(!empty($serviceModel->overview))
              <p>{!! $serviceModel->overview !!}</p>
            @else
              <p>
                <strong>Metal Plus India</strong> manufactures the {{ $serviceModel->title }} to exceed global industrial tolerances, utilizing advanced in-house precision tooling, robotic sheet profiling, and certified quality compliance.
              </p>
              <p>
                Engineered for harsh operating conditions, continuous heavy cycling, and high architectural performance across industrial complexes, chemical facilities, and infrastructure developments.
              </p>
            @endif
          </div>
        </div>

        <!-- Key Engineering Highlights -->
        @if($serviceModel->highlights && $serviceModel->highlights->count() > 0)
          <div class="space-y-4">
            <h3 class="text-lg font-black text-slate-900 tracking-tight flex items-center gap-2">
              <i class="fa-solid fa-award text-amber-500"></i>
              <span>Key Engineering Highlights</span>
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              @foreach($serviceModel->highlights as $hl)
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 hover:border-teal-500/40 hover:bg-teal-50/20 transition flex items-start gap-3.5">
                  <div class="w-10 h-10 rounded-xl bg-teal-50 text-teal-700 border border-teal-200/60 flex items-center justify-center shrink-0 text-base">
                    <i class="{{ $hl->icon ?? 'fa-solid fa-circle-check' }}"></i>
                  </div>
                  <div>
                    <h4 class="text-sm font-bold text-slate-900 mb-1">{{ $hl->title }}</h4>
                    <p class="text-xs text-slate-600 leading-relaxed">{{ $hl->description }}</p>
                  </div>
                </div>
              @endforeach
            </div>
          </div>
        @endif

        <!-- Core System Components & Assemblies -->
        @if($serviceModel->components && $serviceModel->components->count() > 0)
          <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-sm space-y-5">
            <div class="flex items-center gap-2.5 text-xs font-black text-teal-700 uppercase tracking-widest">
              <i class="fa-solid fa-cubes-stacked text-sm"></i>
              <span>System Components & Hardware Assemblies</span>
            </div>
            <h3 class="text-xl font-black text-slate-900 tracking-tight">
              Integrated Technical Assemblies
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              @foreach($serviceModel->components as $cmp)
                @php
                  $rawCmp = $cmp->text ?? '';
                  $decodedCmp = is_string($rawCmp) ? json_decode($rawCmp, true) : (is_array($rawCmp) ? $rawCmp : null);
                  $cmpTitle = is_array($decodedCmp) ? ($decodedCmp['title'] ?? $decodedCmp['text'] ?? '') : ($cmp->title ?: $rawCmp);
                  $cmpDesc = is_array($decodedCmp) ? ($decodedCmp['desc'] ?? $decodedCmp['description'] ?? '') : ($cmp->description ?? '');
                @endphp
                @if(!empty(trim((string) $cmpTitle)))
                  <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/70">
                    <div class="text-xs font-bold text-slate-900 mb-1 flex items-center gap-2">
                      <span class="w-2 h-2 rounded-full bg-teal-500"></span>
                      <span>{{ $cmpTitle }}</span>
                    </div>
                    @if(!empty(trim((string) $cmpDesc)))
                      <p class="text-[11px] text-slate-600 leading-relaxed pl-4">{{ $cmpDesc }}</p>
                    @endif
                  </div>
                @endif
              @endforeach
            </div>
          </div>
        @endif

        <!-- Technical Specs Matrix -->
        @if($serviceModel->specs && $serviceModel->specs->count() > 0)
          <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-sm space-y-5">
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-2.5 text-xs font-black text-teal-700 uppercase tracking-widest">
                <i class="fa-solid fa-sliders text-sm"></i>
                <span>Technical Data Matrix</span>
              </div>
              <span class="text-[11px] font-mono text-slate-400 bg-slate-100 px-2.5 py-1 rounded-full">
                Reference Standards
              </span>
            </div>

            <h3 class="text-xl font-black text-slate-900 tracking-tight">
              Manufacturing & Operating Parameters
            </h3>

            <div class="overflow-x-auto rounded-xl border border-slate-200/80">
              <table class="w-full text-left text-xs sm:text-sm border-collapse">
                <tbody class="divide-y divide-slate-100">
                  @foreach($serviceModel->specs as $idx => $spec)
                    <tr class="hover:bg-slate-50/80 transition {{ $idx % 2 === 0 ? 'bg-slate-50/40' : 'bg-white' }}">
                      <td class="py-3.5 px-4 font-bold text-slate-900 w-2/5 bg-slate-50/60 border-r border-slate-100">
                        {{ $spec->label }}
                      </td>
                      <td class="py-3.5 px-4 text-slate-700 leading-relaxed font-medium">
                        {{ $spec->value }}
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>
        @endif

        <!-- Reference Standards Badges -->
        @if($serviceModel->standards && $serviceModel->standards->count() > 0)
          <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm space-y-3">
            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500">
              Accredited Quality & Compliance Standards
            </h4>
            <div class="flex flex-wrap items-center gap-2 pt-1">
              @foreach($serviceModel->standards as $std)
                @php
                  $stdText = trim((string) ($std->text ?: ($std->code ?? '')));
                @endphp
                @if(!empty($stdText))
                  <span class="px-3 py-1.5 rounded-xl bg-slate-100 border border-slate-200 text-xs font-mono font-bold text-slate-800 flex items-center gap-1.5">
                    <i class="fa-solid fa-certificate text-teal-600"></i>
                    <span>{{ $stdText }}</span>
                    @if(!empty($std->name))
                      <span class="text-slate-500 font-sans font-normal text-[11px]">({{ $std->name }})</span>
                    @endif
                  </span>
                @endif
              @endforeach
            </div>
          </div>
        @endif

        <!-- Industrial Applications Grid -->
        @if($serviceModel->applications && $serviceModel->applications->count() > 0)
          <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-sm space-y-4">
            <h3 class="text-lg font-black text-slate-900 tracking-tight flex items-center gap-2">
              <i class="fa-solid fa-industry text-teal-700"></i>
              <span>Industrial & Commercial Applications</span>
            </h3>
            <p class="text-slate-500 text-xs sm:text-sm">
              Proven installations across diverse mission-critical environments nationwide:
            </p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
              @foreach($serviceModel->applications as $app)
                @php
                  $rawApp = $app->text ?? '';
                  $decodedApp = is_string($rawApp) ? json_decode($rawApp, true) : (is_array($rawApp) ? $rawApp : null);
                  $appTitle = is_array($decodedApp) ? ($decodedApp['title'] ?? $decodedApp['text'] ?? '') : ($app->title ?: $rawApp);
                  $appDesc = is_array($decodedApp) ? ($decodedApp['desc'] ?? $decodedApp['description'] ?? '') : ($app->description ?? '');
                @endphp
                @if(!empty(trim((string) $appTitle)))
                  <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-teal-100 text-teal-800 flex items-center justify-center shrink-0 text-xs">
                      <i class="fa-solid fa-check"></i>
                    </div>
                    <div>
                      <span class="text-xs font-bold text-slate-900 block">{{ $appTitle }}</span>
                      @if(!empty(trim((string) $appDesc)))
                        <span class="text-[11px] text-slate-500 block">{{ $appDesc }}</span>
                      @endif
                    </div>
                  </div>
                @endif
              @endforeach
            </div>
          </div>
        @endif

      </div>

      <!-- RIGHT COLUMN: Sidebar (RFQ Card, Service Switcher, Contact Desk) (4 Cols) -->
      <aside class="lg:col-span-4 space-y-6 lg:sticky lg:top-28">

        <!-- Direct RFQ Action Box -->
        <div
          class="bg-gradient-to-b from-slate-900 to-slate-950 text-white rounded-3xl p-6 sm:p-7 border border-slate-800 shadow-xl relative overflow-hidden space-y-5">
          <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-teal-500/10 rounded-full blur-2xl pointer-events-none"></div>

          <div
            class="inline-flex items-center gap-1.5 text-[10px] font-extrabold uppercase tracking-wider text-teal-300 bg-teal-950/80 border border-teal-500/40 px-2.5 py-0.5 rounded-full">
            <i class="fa-solid fa-bolt"></i> Send Inquiry
          </div>

          <div>
            <h4 class="text-xl font-black text-white tracking-tight">Need a Quotation?</h4>
            <p class="text-xs text-slate-300 mt-1 leading-relaxed">
              Send us your project opening dimensions, bill of quantities, or blueprints for immediate factory pricing.
            </p>
          </div>

          <button onclick="openRfqModal('{{ addslashes($serviceModel->rfq_name ?? $serviceModel->title) }}')"
            class="w-full bg-gradient-to-r from-teal-500 to-teal-700 hover:from-teal-400 hover:to-teal-600 text-white font-extrabold text-xs uppercase tracking-wider py-3.5 rounded-xl transition shadow-lg shadow-teal-900/40 flex items-center justify-center gap-2">
            <span>Request Fast Quote</span> <i class="fa-solid fa-arrow-right text-[10px]"></i>
          </button>

          <div class="pt-2 border-t border-slate-800/80 space-y-2 text-xs">
            <div class="flex items-center justify-between text-slate-400">
              <span>Engineering Cell:</span>
              <span class="text-white font-bold">{{ setting('office_location', 'Indore, MP, India') }}</span>
            </div>
            <div class="flex items-center justify-between text-slate-400">
              <span>Phone / WhatsApp:</span>
              <a href="tel:{{ $cleanPhone }}" class="text-amber-400 font-bold hover:underline">{{ $phone }}</a>
            </div>
            <div class="flex items-center justify-between text-slate-400">
              <span>Email:</span>
              <a href="mailto:{{ $email }}" class="text-teal-400 hover:underline">{{ $email }}</a>
            </div>
          </div>
        </div>

        <!-- Related Engineering Services Card -->
        @if(isset($relatedServices) && $relatedServices->count() > 0)
          <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm space-y-4">
            <div class="flex items-center justify-between">
              <h4 class="text-sm font-black text-slate-900 uppercase tracking-wider flex items-center gap-2">
                <i class="fa-solid fa-shapes text-teal-600"></i>
                <span>{{ ui_trans('related_services', 'Related Services') }}</span>
              </h4>
              <span class="text-[10px] font-mono text-teal-700 font-bold bg-teal-50 border border-teal-200/60 px-2 py-0.5 rounded">
                {{ $serviceModel->category ? $serviceModel->category->name : 'Division' }}
              </span>
            </div>

            <div class="space-y-2.5">
              @foreach($relatedServices as $relSvc)
                @php
                  $relCatSlug = $relSvc->category ? $relSvc->category->slug : 'all';
                  $relUrl = route('services.show', [
                    'locale' => $currentLocale,
                    'category' => $relCatSlug,
                    'service' => $relSvc->slug
                  ]);
                  $relImg = $relSvc->card_image ?: ($relSvc->image ?: 'images/fire-hydrant.png');
                @endphp
                <a href="{{ $relUrl }}" class="group flex items-center gap-3 p-2.5 rounded-2xl bg-slate-50/70 border border-slate-200/70 hover:border-teal-500/50 hover:bg-white hover:shadow-md transition-all duration-200">
                  <div class="w-13 h-13 sm:w-14 sm:h-14 rounded-xl overflow-hidden bg-slate-950 shrink-0 border border-slate-200/80 relative shadow-2xs">
                    <img src="{{ media_url($relImg) }}" 
                      onerror="this.src='{{ asset('images/fire-hydrant.png') }}'" 
                      alt="{{ $relSvc->title }}" 
                      class="w-full h-full object-cover group-hover:scale-110 transition duration-300">
                  </div>
                  <div class="flex-1 min-w-0">
                    <span class="text-[9px] font-mono uppercase text-teal-600 font-bold block truncate tracking-wider">
                      {{ $relSvc->category ? $relSvc->category->name : 'Division' }}
                    </span>
                    <h5 class="text-xs font-bold text-slate-900 group-hover:text-teal-700 transition truncate mt-0.5 leading-snug">
                      {{ $relSvc->title }}
                    </h5>
                    <p class="text-[11px] text-slate-500 truncate mt-0.5 leading-tight">
                      {{ $relSvc->subtitle ?? $relSvc->card_description }}
                    </p>
                  </div>
                  <div class="w-7 h-7 rounded-lg bg-white border border-slate-200 text-slate-400 group-hover:text-teal-600 group-hover:border-teal-400 group-hover:bg-teal-50 flex items-center justify-center shrink-0 transition-all">
                    <i class="fa-solid fa-chevron-right text-[10px] group-hover:translate-x-0.5 transition-transform"></i>
                  </div>
                </a>
              @endforeach
            </div>
          </div>
        @endif

        <!-- All Other Services Interactive Explorer -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm space-y-4">
          <div class="flex items-center justify-between">
            <h4 class="text-sm font-black text-slate-900 uppercase tracking-wider">
              Explore All Services
            </h4>
            <span
              class="text-[10px] font-mono text-teal-700 font-bold bg-teal-50 border border-teal-200/60 px-2 py-0.5 rounded">
              {{ \App\Models\Service::active()->count() }} Services
            </span>
          </div>

          <div class="space-y-1.5 text-xs max-h-[460px] overflow-y-auto pr-1">
            @foreach(\App\Models\Service::active()->with('category')->get() as $otherSvc)
              @php
                $isCurrent = ($otherSvc->id === $serviceModel->id);
                $otherCatSlug = $otherSvc->category ? $otherSvc->category->slug : 'all';
                $otherUrl = route('services.show', [
                  'locale' => $currentLocale,
                  'category' => $otherCatSlug,
                  'service' => $otherSvc->slug
                ]);
              @endphp
              <a href="{{ $otherUrl }}" 
                class="flex items-center justify-between p-2.5 rounded-xl border transition {{ $isCurrent ? 'bg-teal-50 border-teal-200 text-teal-800 font-bold shadow-2xs' : 'bg-slate-50/60 border-slate-200/60 text-slate-700 hover:bg-white hover:border-teal-400/60 hover:text-teal-800' }}">
                <span class="truncate pr-2">{{ $otherSvc->title }}</span>
                <i class="fa-solid fa-chevron-right text-[9px] {{ $isCurrent ? 'text-teal-600' : 'text-slate-400' }}"></i>
              </a>
            @endforeach
          </div>
        </div>

        <!-- External Reference Link Box -->
        <div class="bg-slate-100 rounded-2xl p-4 border border-slate-200 text-xs text-slate-600 space-y-2">
          <div class="font-bold text-slate-800 flex items-center justify-between">
            <span>Official Web Reference</span>
            <i class="fa-solid fa-globe text-teal-600"></i>
          </div>
          <p class="text-[11px] text-slate-500">
            For further corporate details or official publications on metalplusindia.com:
          </p>
          <a href="https://metalplusindia.com/" target="_blank" rel="noopener noreferrer"
            class="text-teal-700 hover:text-teal-900 font-extrabold flex items-center justify-between hover:underline pt-1">
            <span>Visit metalplusindia.com</span>
            <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
          </a>
        </div>

      </aside>

    </div>
  </main>

  <!-- ================= ENGINEERING CONSULTATION STRIP ================= -->
  <section class="max-w-7xl mx-auto px-4 pb-16">
    <div
      class="bg-gradient-to-r from-[#041122] via-[#091b33] to-[#041122] text-white rounded-3xl p-8 sm:p-12 border border-slate-800 shadow-2xl relative overflow-hidden flex flex-col lg:flex-row items-center justify-between gap-8">
      <div class="absolute -right-20 -bottom-20 w-96 h-96 bg-teal-500/15 rounded-full blur-3xl pointer-events-none"></div>
      <div class="absolute -left-20 -top-20 w-80 h-80 bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>

      <div class="space-y-3 text-center lg:text-left relative z-10 max-w-2xl">
        <div
          class="inline-flex items-center gap-2 bg-amber-400/15 border border-amber-400/30 text-amber-300 text-[11px] font-extrabold px-3 py-1 rounded-full uppercase tracking-wider">
          <i class="fa-solid fa-headset text-amber-400"></i> Technical Consultation Desk
        </div>
        <h4 class="text-2xl sm:text-3xl font-black text-white tracking-tight leading-snug">
          Custom Fabrication Drawings or Exact Estimation?
        </h4>
        <p class="text-xs sm:text-sm text-slate-300 leading-relaxed max-w-xl">
          Our engineering cell in Indore reviews CAD drawings (.dwg, .step, .pdf) for rolling shutters, certified fire
          doors, fire hydrant setups, pressure vessels, and piping networks.
        </p>
      </div>

      <div class="flex flex-wrap items-center justify-center gap-3 relative z-10">
        <button onclick="openRfqModal('{{ addslashes($serviceModel->rfq_name ?? $serviceModel->title) }}')"
          class="bg-amber-500 hover:bg-amber-400 text-slate-950 font-black text-xs uppercase px-6 py-3.5 rounded-xl transition shadow-xl shadow-amber-500/25 flex items-center gap-2">
          <span>Request Fast Quote</span> <i class="fa-solid fa-arrow-right"></i>
        </button>
        <a href="{{ route('services.index', ['locale' => $currentLocale]) }}"
          class="border border-slate-700 bg-slate-800/80 hover:border-teal-400 hover:bg-slate-800 text-white text-xs font-bold uppercase px-5 py-3.5 rounded-xl transition flex items-center gap-2">
          <i class="fa-solid fa-list text-amber-400"></i> View All Services
        </a>
      </div>
    </div>
  </section>

@endsection
