<!DOCTYPE html>
<html lang="{{ current_locale() }}" id="html-root" dir="{{ is_rtl() ? 'rtl' : 'ltr' }}" class="scroll-smooth">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <!-- Dynamic Localized SEO -->
  @yield('seo')

  <!-- Google Font: Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

  <!-- Vite Compiled Assets (Tailwind CSS + Alpine.js) -->
  @vite(['resources/css/app.css', 'resources/js/app.js'])

  <style>
    :root {
      /* Dynamic calculated baseline: Top Bar (~38px) + Navbar (~73px) = ~111px */
      --header-height: 111px;
    }

    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
    }

    /* Video Hero Cover Styling (Crisp foreground media, no blur or distortion) */
    .hero-video-wrap {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      overflow: hidden;
      z-index: 1;
      background-color: #030712;
    }

    .hero-video-wrap video {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      object-position: center;
      filter: none !important;
      -webkit-filter: none !important;
      backdrop-filter: none !important;
      opacity: 1;
    }

    /* Hero Section Responsive Height Fit */
    #home {
      height: calc(100vh - var(--header-height, 111px));
      height: calc(100dvh - var(--header-height, 111px));
      min-height: 0;
      max-height: calc(100vh - var(--header-height, 111px));
      max-height: calc(100dvh - var(--header-height, 111px));
    }

    @media (max-width: 767.98px) {
      #home.hero-video-showcase {
        height: auto;
        min-height: 0;
        max-height: none;
        aspect-ratio: 16 / 9;
      }
    }
  </style>
</head>

<body class="bg-slate-50 text-slate-800 antialiased selection:bg-teal-600 selection:text-white">

  <!-- TOP BAR -->
  @include('layouts.topbar')

  <!-- STICKY NAVBAR -->
  @include('layouts.header')

  <!-- MAIN CONTENT -->
  <main>
    @yield('content')
  </main>

  <!-- FOOTER -->
  @include('layouts.footer')

  <!-- RFQ MODAL -->
  @include('components.rfq-modal')

  <!-- FLOATING WHATSAPP -->
  @include('components.whatsapp-float')

  <!-- Dynamic Header Height Calculation Script -->
  <script>
    (function () {
      function syncHeaderHeight() {
        try {
          var h = document.querySelector('header');
          var t = h ? h.previousElementSibling : null;
          if (h && t) {
            var total = Math.round(t.getBoundingClientRect().height + h.getBoundingClientRect().height);
            if (total > 0) document.documentElement.style.setProperty('--header-height', total + 'px');
          }
        } catch (e) { }
      }
      window.addEventListener('DOMContentLoaded', syncHeaderHeight);
      window.addEventListener('load', syncHeaderHeight);
      window.addEventListener('resize', syncHeaderHeight);
      window.addEventListener('orientationchange', syncHeaderHeight);
    })();
  </script>

  @stack('scripts')
</body>
</html>
