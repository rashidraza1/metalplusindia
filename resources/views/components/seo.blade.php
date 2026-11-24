@props([
    'title' => null,
    'description' => null,
    'image' => null,
    'type' => 'website',
])

@php
    $siteName = setting('site_name', 'Metal Plus India');
    $pageTitle = $title ? "$title | $siteName" : setting('default_meta_title', 'Metal Plus India | Precision Metal Fabrication & Turned Components');
    $pageDesc = $description ?? setting('default_meta_description', 'ISO 9001:2015 certified manufacturer of precision metal fabrication, fire doors, tanks and industrial components.');
    $ogImage = $image ? media_url($image, 'images/fire-hydrant.png') : media_url(setting('og_image', 'images/fire-hydrant.png'));
    $currentUrl = url()->current();
    $activeLangs = active_languages();
@endphp

<title>{{ $pageTitle }}</title>
<meta name="description" content="{{ $pageDesc }}">
<link rel="canonical" href="{{ $currentUrl }}">

<!-- Multi-Language Hreflang Tags -->
@foreach($activeLangs as $lang)
    <link rel="alternate" hreflang="{{ $lang->code }}" href="{{ localized_url($lang->code) }}">
@endforeach
<link rel="alternate" hreflang="x-default" href="{{ localized_url('en') }}">

<!-- Open Graph / Facebook -->
<meta property="og:type" content="{{ $type }}">
<meta property="og:url" content="{{ $currentUrl }}">
<meta property="og:title" content="{{ $pageTitle }}">
<meta property="og:description" content="{{ $pageDesc }}">
<meta property="og:image" content="{{ $ogImage }}">
<meta property="og:site_name" content="{{ $siteName }}">

<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $pageTitle }}">
<meta name="twitter:description" content="{{ $pageDesc }}">
<meta name="twitter:image" content="{{ $ogImage }}">

<!-- Structured Data (JSON-LD Organization) -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "Metal Plus India",
  "url": "{{ url('/') }}",
  "logo": "{{ media_url(setting('site_logo', 'images/logo/logo-1.png')) }}",
  "contactPoint": {
    "@type": "ContactPoint",
    "telephone": "{{ setting('phone', '+91 93024 55550') }}",
    "contactType": "customer service",
    "email": "{{ setting('email', 'info@metalplusindia.com') }}",
    "areaServed": "IN",
    "availableLanguage": ["English", "Hindi", "German", "Spanish", "Arabic"]
  },
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Sanwer Road Industrial Area",
    "addressLocality": "Indore",
    "addressRegion": "Madhya Pradesh",
    "postalCode": "452015",
    "addressCountry": "IN"
  }
}
</script>
