@extends('layouts.app')

@section('seo')
  @include('components.seo', [
    'title' => ui_trans('btn_quote', 'Request a Fast Quote (RFQ)') . ' | ' . setting('site_name', 'Metal Plus India'),
    'description' => 'Submit your engineering specifications and CAD drawings to Metal Plus India for precision fabrication, fire protection, and industrial access systems quotation.',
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
      <span class="text-teal-400 font-semibold">{{ ui_trans('btn_quote', 'Request a Quote') }}</span>
    </div>
  </div>

  <!-- ==========================================
       HERO BANNER
       ========================================== -->
  <section class="py-14 sm:py-20 bg-gradient-to-b from-slate-900 via-slate-950 to-slate-950 border-b border-slate-800 relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 text-center">
      <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-mono font-bold tracking-wider uppercase bg-teal-950/80 text-teal-300 border border-teal-500/30 mb-4">
        <i class="fa-solid fa-calculator"></i>
        <span>24-Hour Turnaround Technical Proposal</span>
      </div>
      <h1 class="text-3xl sm:text-5xl font-black text-white tracking-tight mb-4">
        {{ ui_trans('rfq_heading', 'Request for Quotation (RFQ)') }}
      </h1>
      <p class="text-slate-300 max-w-2xl mx-auto text-sm sm:text-base leading-relaxed">
        Upload your drawings or detail your project scope. Our estimating and drafting team will calculate exact raw material optimization and production pricing.
      </p>
    </div>
  </section>

  <!-- ==========================================
       RFQ FORM SECTION
       ========================================== -->
  <section class="py-16 sm:py-20 bg-slate-950">
    <div class="max-w-4xl mx-auto px-4 sm:px-6">

      @if(session('success'))
        <div class="mb-8 p-5 rounded-2xl bg-teal-950/90 border border-teal-500/50 text-teal-300 flex items-center gap-3">
          <i class="fa-solid fa-circle-check text-2xl text-teal-400 shrink-0"></i>
          <div>
            <h4 class="font-bold text-sm">Quotation Request Registered!</h4>
            <p class="text-xs">{{ session('success') }}</p>
          </div>
        </div>
      @endif

      @if($errors->any())
        <div class="mb-8 p-4 rounded-xl bg-rose-950/90 border border-rose-500/50 text-rose-300">
          <div class="flex items-center gap-2 font-bold text-sm mb-1">
            <i class="fa-solid fa-triangle-exclamation"></i>
            <span>Please complete all required fields:</span>
          </div>
          <ul class="list-disc list-inside text-xs space-y-1">
            @foreach($errors->all() as $err)
              <li>{{ $err }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <div class="p-8 sm:p-12 rounded-3xl bg-slate-900/90 border border-slate-800 shadow-2xl relative">
        
        <form action="{{ route('rfq.submit', ['locale' => $currentLocale]) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
          @csrf

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
              <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2" for="rfq_name">
                Full Name / Contact Person <span class="text-rose-400">*</span>
              </label>
              <input type="text" id="rfq_name" name="name" required value="{{ old('name') }}"
                     placeholder="e.g. Anand Verma"
                     class="w-full px-4 py-3.5 bg-slate-950 border border-slate-800 rounded-xl text-xs text-white placeholder-slate-500 focus:outline-none focus:border-teal-500 transition">
            </div>

            <div>
              <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2" for="rfq_phone">
                Phone / WhatsApp Number <span class="text-rose-400">*</span>
              </label>
              <input type="text" id="rfq_phone" name="phone" required value="{{ old('phone') }}"
                     placeholder="+91 93024 55550"
                     class="w-full px-4 py-3.5 bg-slate-950 border border-slate-800 rounded-xl text-xs text-white placeholder-slate-500 focus:outline-none focus:border-teal-500 transition">
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
              <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2" for="rfq_email">
                Corporate Email <span class="text-rose-400">*</span>
              </label>
              <input type="email" id="rfq_email" name="email" required value="{{ old('email') }}"
                     placeholder="anand@company.com"
                     class="w-full px-4 py-3.5 bg-slate-950 border border-slate-800 rounded-xl text-xs text-white placeholder-slate-500 focus:outline-none focus:border-teal-500 transition">
            </div>

            <div>
              <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2" for="rfq_company">
                Company Name / EPC Contractor
              </label>
              <input type="text" id="rfq_company" name="company" value="{{ old('company') }}"
                     placeholder="e.g. Premier Construction Ltd."
                     class="w-full px-4 py-3.5 bg-slate-950 border border-slate-800 rounded-xl text-xs text-white placeholder-slate-500 focus:outline-none focus:border-teal-500 transition">
            </div>
          </div>

          <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2" for="rfq_service">
              Target Product or Engineering Division
            </label>
            <select id="rfq_service" name="service_id"
                    class="w-full px-4 py-3.5 bg-slate-950 border border-slate-800 rounded-xl text-xs text-white focus:outline-none focus:border-teal-500 transition">
              <option value="">-- Select Product / Service Category --</option>
              @foreach($services as $svc)
                <option value="{{ $svc->id }}" {{ (old('service_id') == $svc->id || $selectedService == $svc->slug || $selectedService == $svc->title) ? 'selected' : '' }}>
                  {{ $svc->title }} ({{ $svc->category ? $svc->category->name : 'Division' }})
                </option>
              @endforeach
            </select>
          </div>

          <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2" for="rfq_requirements">
              Bill of Materials / Specifications / Scope <span class="text-rose-400">*</span>
            </label>
            <textarea id="rfq_requirements" name="requirements" rows="6" required
                      placeholder="Please specify:&#10;1. Material grade (MS IS 2062, SS 304, SS 316, Hastelloy, etc.)&#10;2. Dimensions / Pipe Sizes / Pressure Ratings&#10;3. Quantity & Target Delivery Schedule&#10;4. Required certifications (Radiography, Ultrasonic, Hydrostatic, CBRI/UL)"
                      class="w-full px-4 py-3.5 bg-slate-950 border border-slate-800 rounded-xl text-xs text-white placeholder-slate-500 focus:outline-none focus:border-teal-500 transition font-mono">{{ old('requirements') }}</textarea>
          </div>

          <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2" for="rfq_attachment">
              Upload Technical Drawings / Datasheet <span class="text-slate-500 lowercase">(PDF, DWG, DXF, STEP, ZIP, max 10MB)</span>
            </label>
            <input type="file" id="rfq_attachment" name="attachment"
                   class="w-full px-4 py-3 bg-slate-950 border border-slate-800 rounded-xl text-xs text-slate-400 file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-slate-800 file:text-teal-400 hover:file:bg-slate-700">
          </div>

          <div class="pt-4">
            <button type="submit" class="w-full py-4 bg-gradient-to-r from-teal-500 to-amber-500 hover:from-teal-400 hover:to-amber-400 text-slate-950 font-black rounded-xl text-xs uppercase tracking-wider transition shadow-2xl shadow-teal-950/60 flex items-center justify-center gap-2">
              <i class="fa-solid fa-calculator"></i>
              <span>Submit RFQ for Engineering Review</span>
            </button>
          </div>

          <div class="text-center pt-2">
            <span class="text-[11px] text-slate-500 font-mono">
              <i class="fa-solid fa-lock text-teal-400 mr-1"></i>
              All customer technical drawings and intellectual property are protected under NDA.
            </span>
          </div>

        </form>

      </div>

    </div>
  </section>

@endsection
