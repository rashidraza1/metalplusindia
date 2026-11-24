@extends('layouts.app')

@section('seo')
  @include('components.seo', [
    'title' => ui_trans('nav_contact', 'Contact Us') . ' | ' . setting('site_name', 'Metal Plus India'),
    'description' => 'Get in touch with Metal Plus India technical sales and engineering desk in Indore, India. Phone: ' . setting('contact_phone', '+91 93024 55550') . ', Email: ' . setting('contact_email', 'info@metalplusindia.com'),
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
      <span class="text-teal-400 font-semibold">{{ ui_trans('nav_contact', 'Contact Us') }}</span>
    </div>
  </div>

  <!-- ==========================================
       HERO BANNER
       ========================================== -->
  <section class="py-14 sm:py-20 bg-gradient-to-b from-slate-900 via-slate-950 to-slate-950 border-b border-slate-800 relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 text-center">
      <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-mono font-bold tracking-wider uppercase bg-teal-950/80 text-teal-300 border border-teal-500/30 mb-4">
        <i class="fa-solid fa-headset"></i>
        <span>Direct Engineering Desk</span>
      </div>
      <h1 class="text-3xl sm:text-5xl font-black text-white tracking-tight mb-4">
        {{ ui_trans('contact_heading', 'Connect with Our Technical Team') }}
      </h1>
      <p class="text-slate-300 max-w-2xl mx-auto text-sm sm:text-base leading-relaxed">
        Whether you require a project tender quotation, fabrication feasibility study, or site survey, our engineers respond promptly.
      </p>
    </div>
  </section>

  <!-- ==========================================
       CONTACT GRID (Details + Form)
       ========================================== -->
  <section class="py-16 sm:py-20 bg-slate-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">

      <!-- Flash Success Message -->
      @if(session('success'))
        <div class="mb-8 p-4 rounded-xl bg-teal-950/90 border border-teal-500/50 text-teal-300 flex items-center gap-3">
          <i class="fa-solid fa-circle-check text-lg shrink-0 text-teal-400"></i>
          <div>
            <h4 class="font-bold text-sm">Submission Successful!</h4>
            <p class="text-xs">{{ session('success') }}</p>
          </div>
        </div>
      @endif

      <!-- Error Validation Summary -->
      @if($errors->any())
        <div class="mb-8 p-4 rounded-xl bg-rose-950/90 border border-rose-500/50 text-rose-300">
          <div class="flex items-center gap-2 font-bold text-sm mb-1">
            <i class="fa-solid fa-triangle-exclamation"></i>
            <span>Please correct the errors below:</span>
          </div>
          <ul class="list-disc list-inside text-xs space-y-1">
            @foreach($errors->all() as $err)
              <li>{{ $err }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">

        <!-- Left Column: Contact Cards -->
        <div class="lg:col-span-5 space-y-6">
          
          <div class="p-6 rounded-2xl bg-slate-900/90 border border-slate-800 shadow-xl space-y-6">
            <h3 class="text-lg font-bold text-white border-b border-slate-800 pb-3 flex items-center gap-2">
              <i class="fa-solid fa-building text-teal-400"></i>
              <span>Corporate & Works Office</span>
            </h3>

            <!-- Address -->
            <div class="flex items-start gap-4">
              <div class="w-10 h-10 rounded-xl bg-teal-500/10 border border-teal-500/20 text-teal-400 flex items-center justify-center shrink-0">
                <i class="fa-solid fa-location-dot"></i>
              </div>
              <div class="text-xs">
                <span class="text-slate-400 block font-medium uppercase mb-0.5">Manufacturing Plant & Office</span>
                <p class="text-white leading-relaxed font-semibold">
                  {{ setting('office_address', 'Scheme No. 78, Part II, Vijay Nagar, Indore, Madhya Pradesh 452010, India') }}
                </p>
              </div>
            </div>

            <!-- Phone -->
            <div class="flex items-start gap-4">
              <div class="w-10 h-10 rounded-xl bg-teal-500/10 border border-teal-500/20 text-teal-400 flex items-center justify-center shrink-0">
                <i class="fa-solid fa-phone-volume"></i>
              </div>
              <div class="text-xs">
                <span class="text-slate-400 block font-medium uppercase mb-0.5">Direct Technical Sales</span>
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', setting('contact_phone', '+919302455550')) }}" class="text-teal-400 hover:text-teal-300 font-mono font-bold text-sm block">
                  {{ setting('contact_phone', '+91 93024 55550') }}
                </a>
                <span class="text-[11px] text-slate-400 block mt-0.5">Monday to Saturday: 9:00 AM – 7:30 PM IST</span>
              </div>
            </div>

            <!-- Email -->
            <div class="flex items-start gap-4">
              <div class="w-10 h-10 rounded-xl bg-amber-500/10 border border-amber-500/20 text-amber-400 flex items-center justify-center shrink-0">
                <i class="fa-solid fa-envelope-open-text"></i>
              </div>
              <div class="text-xs">
                <span class="text-slate-400 block font-medium uppercase mb-0.5">Official RFQ Desk</span>
                <a href="mailto:{{ setting('contact_email', 'info@metalplusindia.com') }}" class="text-amber-400 hover:text-amber-300 font-semibold block">
                  {{ setting('contact_email', 'info@metalplusindia.com') }}
                </a>
              </div>
            </div>

            <!-- WhatsApp Direct Link -->
            <div class="pt-2">
              <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', setting('whatsapp_number', '+919302455550')) }}?text=Hello%20Metal%20Plus%20India,%20I%20have%20an%20enquiry." 
                 target="_blank" rel="noopener noreferrer" 
                 class="w-full py-3.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs uppercase tracking-wider flex items-center justify-center gap-2 transition shadow-lg">
                <i class="fa-brands fa-whatsapp text-base"></i>
                <span>Instant WhatsApp Consultation</span>
              </a>
            </div>

          </div>

          <!-- Quality Guarantee Note -->
          <div class="p-6 rounded-2xl bg-gradient-to-br from-teal-950/40 via-slate-900 to-slate-900 border border-teal-500/30 text-xs text-slate-300 space-y-2">
            <div class="flex items-center gap-2 text-teal-400 font-bold uppercase tracking-wider">
              <i class="fa-solid fa-award text-sm"></i>
              <span>ISO 9001:2015 Assured Process</span>
            </div>
            <p class="leading-relaxed">
              Every inquiry is logged with an engineering reference number. Our drafting team reviews tolerances, metallurgical requirements, and test requirements before quotation issuance.
            </p>
          </div>

        </div>

        <!-- Right Column: Interactive Contact Form -->
        <div class="lg:col-span-7">
          <div class="p-8 sm:p-10 rounded-2xl bg-slate-900/90 border border-slate-800 shadow-2xl">
            <h3 class="text-xl font-bold text-white mb-2">Send an Official Enquiry</h3>
            <p class="text-xs text-slate-400 mb-8">Fill out the details below. Our technical desk will connect within 24 business hours.</p>

            <form action="{{ route('contact.submit', ['locale' => $currentLocale]) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
              @csrf

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                  <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5" for="name">
                    Full Name <span class="text-rose-400">*</span>
                  </label>
                  <input type="text" id="name" name="name" required value="{{ old('name') }}"
                         placeholder="e.g. Er. Rajesh Sharma"
                         class="w-full px-4 py-3 bg-slate-950 border border-slate-800 rounded-xl text-xs text-white placeholder-slate-500 focus:outline-none focus:border-teal-500 transition">
                </div>

                <div>
                  <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5" for="email">
                    Corporate Email <span class="text-rose-400">*</span>
                  </label>
                  <input type="email" id="email" name="email" required value="{{ old('email') }}"
                         placeholder="name@company.com"
                         class="w-full px-4 py-3 bg-slate-950 border border-slate-800 rounded-xl text-xs text-white placeholder-slate-500 focus:outline-none focus:border-teal-500 transition">
                </div>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                  <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5" for="phone">
                    Phone / WhatsApp Number
                  </label>
                  <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                         placeholder="+91 98765 43210"
                         class="w-full px-4 py-3 bg-slate-950 border border-slate-800 rounded-xl text-xs text-white placeholder-slate-500 focus:outline-none focus:border-teal-500 transition">
                </div>

                <div>
                  <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5" for="company">
                    Company / Organization
                  </label>
                  <input type="text" id="company" name="company" value="{{ old('company') }}"
                         placeholder="e.g. Larsen & Toubro, BHEL, etc."
                         class="w-full px-4 py-3 bg-slate-950 border border-slate-800 rounded-xl text-xs text-white placeholder-slate-500 focus:outline-none focus:border-teal-500 transition">
                </div>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                  <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5" for="service_id">
                    Relevant Engineering Division
                  </label>
                  <select id="service_id" name="service_id"
                          class="w-full px-4 py-3 bg-slate-950 border border-slate-800 rounded-xl text-xs text-white focus:outline-none focus:border-teal-500 transition">
                    <option value="">-- Select Product / Service --</option>
                    @foreach($services as $svc)
                      <option value="{{ $svc->id }}" {{ old('service_id') == $svc->id ? 'selected' : '' }}>
                        {{ $svc->title }}
                      </option>
                    @endforeach
                  </select>
                </div>

                <div>
                  <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5" for="subject">
                    Subject / Project Code
                  </label>
                  <input type="text" id="subject" name="subject" value="{{ old('subject') }}"
                         placeholder="e.g. Fire Hydrant Tender Requirement"
                         class="w-full px-4 py-3 bg-slate-950 border border-slate-800 rounded-xl text-xs text-white placeholder-slate-500 focus:outline-none focus:border-teal-500 transition">
                </div>
              </div>

              <div>
                <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5" for="message">
                  Detailed Project Requirements & Specifications <span class="text-rose-400">*</span>
                </label>
                <textarea id="message" name="message" rows="5" required
                          placeholder="Provide dimensions, materials (SS304, SS316, MS), pressure ratings, quantities, and site delivery location..."
                          class="w-full px-4 py-3 bg-slate-950 border border-slate-800 rounded-xl text-xs text-white placeholder-slate-500 focus:outline-none focus:border-teal-500 transition">{{ old('message') }}</textarea>
              </div>

              <div>
                <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5" for="attachment">
                  Attach Drawing or Spec Sheet <span class="text-slate-500 lowercase">(PDF, DWG, DXF, STEP, ZIP, max 10MB)</span>
                </label>
                <input type="file" id="attachment" name="attachment"
                       class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-xs text-slate-400 file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-slate-800 file:text-teal-400 hover:file:bg-slate-700">
              </div>

              <div class="pt-2">
                <button type="submit" class="w-full py-4 bg-gradient-to-r from-teal-500 to-amber-500 hover:from-teal-400 hover:to-amber-400 text-slate-950 font-black rounded-xl text-xs uppercase tracking-wider transition shadow-xl shadow-teal-950/60 flex items-center justify-center gap-2">
                  <i class="fa-solid fa-paper-plane"></i>
                  <span>Submit Engineering Enquiry</span>
                </button>
              </div>

            </form>
          </div>
        </div>

      </div>

    </div>
  </section>

@endsection
