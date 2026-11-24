@extends('layouts.app')

@section('seo')
  @include('components.seo', [
    'title' => ui_trans('nav_gallery', 'Project & Facility Gallery') . ' | ' . setting('site_name', 'Metal Plus India'),
    'description' => 'Explore photos of our manufacturing plant, CNC machinery, fabrication works, fire protection installations, and industrial door assemblies in Indore, India.',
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
      <span class="text-teal-400 font-semibold">{{ ui_trans('nav_gallery', 'Gallery') }}</span>
    </div>
  </div>

  <!-- ==========================================
       HERO BANNER
       ========================================== -->
  <section class="py-14 sm:py-20 bg-gradient-to-b from-slate-900 via-slate-950 to-slate-950 border-b border-slate-800 relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 text-center">
      <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-mono font-bold tracking-wider uppercase bg-teal-950/80 text-teal-300 border border-teal-500/30 mb-4">
        <i class="fa-solid fa-images"></i>
        <span>Manufacturing & Project Visuals</span>
      </div>
      <h1 class="text-3xl sm:text-5xl font-black text-white tracking-tight mb-4">
        Project Portfolio & Plant Gallery
      </h1>
      <p class="text-slate-300 max-w-2xl mx-auto text-sm sm:text-base leading-relaxed">
        A visual showcase of our automated manufacturing floor, precision machinery, completed turnkey installations, and custom engineering fabrications.
      </p>
    </div>
  </section>

  <!-- ==========================================
       GALLERY GRID (Interactive Category Tabs)
       ========================================== -->
  <section class="py-16 bg-slate-950 min-h-[60vh]" x-data="{ activeCat: 'all', previewImg: null, previewTitle: '' }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">

      <!-- Category Filter Tabs -->
      <div class="flex flex-wrap items-center justify-center gap-2 sm:gap-3 mb-12">
        <button @click="activeCat = 'all'"
                :class="activeCat === 'all' ? 'bg-gradient-to-r from-teal-500 to-amber-500 text-slate-950 border-teal-400 font-black shadow-lg' : 'bg-slate-900 text-slate-300 border-slate-800 hover:border-teal-500/40 hover:text-white'"
                class="px-5 py-2.5 rounded-xl text-xs font-bold transition flex items-center gap-2 border">
          <i class="fa-solid fa-shapes"></i>
          <span>{{ ui_trans('tab_all', 'All Photos') }}</span>
          <span class="px-2 py-0.5 rounded-full text-[10px] bg-slate-950/40">{{ $items->count() }}</span>
        </button>

        @foreach($categories as $cat)
          <button @click="activeCat = '{{ $cat->id }}'"
                  :class="activeCat === '{{ $cat->id }}' ? 'bg-gradient-to-r from-teal-500 to-amber-500 text-slate-950 border-teal-400 font-black shadow-lg' : 'bg-slate-900 text-slate-300 border-slate-800 hover:border-teal-500/40 hover:text-white'"
                  class="px-5 py-2.5 rounded-xl text-xs font-bold transition flex items-center gap-2 border">
            <span>{{ $cat->name }}</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] bg-slate-950/40">{{ $cat->items->count() }}</span>
          </button>
        @endforeach
      </div>

      <!-- Gallery Grid -->
      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse($items as $item)
          <div x-show="activeCat === 'all' || activeCat === '{{ $item->category_id }}'"
               x-transition:enter="transition ease-out duration-300"
               x-transition:enter-start="opacity-0 scale-95"
               x-transition:enter-end="opacity-100 scale-100"
               class="group relative bg-slate-900 rounded-2xl overflow-hidden border border-slate-800 hover:border-teal-500/50 shadow-lg hover:shadow-2xl hover:shadow-teal-950/40 transition duration-300 cursor-pointer"
               @click="previewImg = '{{ media_url($item->file_path, 'images/fire-hydrant.png') }}'; previewTitle = '{{ addslashes($item->title) }}'">
            
            <div class="aspect-video sm:aspect-square bg-slate-950 overflow-hidden">
              <img src="{{ media_url($item->file_path, 'images/fire-hydrant.png') }}" 
                   alt="{{ $item->title }}" 
                   loading="lazy"
                   class="w-full h-full object-cover object-center group-hover:scale-110 transition duration-500">
            </div>

            <!-- Hover Overlay -->
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-5">
              <span class="text-xs font-mono text-teal-300 uppercase tracking-wider mb-1">
                {{ $item->category ? $item->category->name : 'Metal Plus India' }}
              </span>
              <h4 class="text-sm font-bold text-white line-clamp-2 mb-2">{{ $item->title }}</h4>
              @if($item->caption)
                <p class="text-[11px] text-slate-300 line-clamp-2">{{ $item->caption }}</p>
              @endif
              <div class="mt-3 flex items-center gap-1.5 text-xs text-amber-300 font-bold">
                <i class="fa-solid fa-expand text-[10px]"></i>
                <span>Click to View</span>
              </div>
            </div>

          </div>
        @empty
          <!-- Fallback items from public/images if gallery DB is empty initially -->
          @php
            $defaultPhotos = [
              ['file' => 'images/fire-hydrant.png', 'title' => 'Hydrant Valve Assembly Workstation', 'cat' => 'Fire Protection'],
              ['file' => 'images/logo-1.png', 'title' => 'Client Quality Verification', 'cat' => 'Clients'],
              ['file' => 'images/logo-2.png', 'title' => 'Automated Fabrication Cell', 'cat' => 'Fabrication'],
              ['file' => 'images/logo-3.png', 'title' => 'Heavy Rolling Shutter Installation', 'cat' => 'Access Systems'],
              ['file' => 'images/logo-4.png', 'title' => 'Industrial Storage Vessel Hydro-Testing', 'cat' => 'Process Tanks'],
              ['file' => 'images/logo-5.png', 'title' => 'Anchor Bolt Precision Threading', 'cat' => 'Hardware'],
            ];
          @endphp
          @foreach($defaultPhotos as $photo)
            <div class="group relative bg-slate-900 rounded-2xl overflow-hidden border border-slate-800 hover:border-teal-500/50 shadow-lg hover:shadow-2xl transition duration-300 cursor-pointer"
                 @click="previewImg = '{{ media_url($photo['file']) }}'; previewTitle = '{{ addslashes($photo['title']) }}'">
              <div class="aspect-square bg-slate-950 overflow-hidden flex items-center justify-center p-4">
                <img src="{{ media_url($photo['file']) }}" alt="{{ $photo['title'] }}" class="max-h-full max-w-full object-contain group-hover:scale-105 transition duration-500">
              </div>
              <div class="p-4 bg-slate-900/90 border-t border-slate-800">
                <span class="text-[10px] font-mono uppercase text-teal-400 block mb-1">{{ $photo['cat'] }}</span>
                <h4 class="text-xs font-bold text-white truncate">{{ $photo['title'] }}</h4>
              </div>
            </div>
          @endforeach
        @endforelse
      </div>

      <!-- Lightbox Modal Preview -->
      <div x-show="previewImg" 
           x-cloak
           @keydown.escape.window="previewImg = null"
           class="fixed inset-0 z-50 bg-slate-950/95 backdrop-blur-md flex items-center justify-center p-4 sm:p-6"
           x-transition:enter="transition ease-out duration-200"
           x-transition:enter-start="opacity-0"
           x-transition:enter-end="opacity-100"
           x-transition:leave="transition ease-in duration-150"
           x-transition:leave-start="opacity-100"
           x-transition:leave-end="opacity-0">
        
        <div class="relative max-w-5xl w-full bg-slate-900 rounded-2xl border border-slate-800 overflow-hidden shadow-2xl"
             @click.away="previewImg = null">
          
          <div class="flex items-center justify-between p-4 bg-slate-950 border-b border-slate-800">
            <h3 class="text-sm font-bold text-white truncate" x-text="previewTitle"></h3>
            <button @click="previewImg = null" class="w-8 h-8 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white flex items-center justify-center transition">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="p-4 bg-slate-950/80 flex items-center justify-center max-h-[75vh] overflow-hidden">
            <img :src="previewImg" :alt="previewTitle" class="max-h-[70vh] max-w-full object-contain rounded-lg">
          </div>
        </div>

      </div>

    </div>
  </section>

@endsection
