@props([
    'title' => config('app.name', 'Bandara Cakrabhuwana'),
    'description' => 'Website resmi Bandar Udara Cakrabhuwana, Kota Cirebon, Jawa Barat.',
    'canonical' => url()->current(),
    'image' => asset('images/logo-header.png'),
    'type' => 'website',
    'robots' => null,
    'withHeaderPadding' => true,
    'preloadImage' => null,
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="overflow-x-hidden scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="canonical" href="{{ $canonical }}">
    @if($preloadImage)
        @if(is_array($preloadImage))
            <link rel="preload" as="image" href="{{ $preloadImage['mobile'] }}" media="(max-width: 768px)" fetchpriority="high" type="image/webp">
            <link rel="preload" as="image" href="{{ $preloadImage['desktop'] }}" media="(min-width: 769px)" fetchpriority="high" type="image/webp">
        @else
            <link rel="preload" as="image" href="{{ $preloadImage }}" fetchpriority="high">
        @endif
    @endif

    <meta property="og:type" content="{{ $type }}">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:image" content="{{ $image }}">
    <meta property="og:image:alt" content="{{ $title }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:site_name" content="{{ config('app.name', 'Bandara Cakrabhuwana') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title }}">
    <meta name="twitter:description" content="{{ $description }}">
    <meta name="twitter:image" content="{{ $image }}">
    @if($robots)
        <meta name="robots" content="{{ $robots }}">
    @endif

    <!-- Local SEO Geo Meta Tags -->
    <meta name="geo.region" content="ID-JB">
    <meta name="geo.placename" content="Kota Cirebon">
    <meta name="geo.position" content="-6.756583;108.539964">
    <meta name="ICBM" content="-6.756583, 108.539964">

    <!-- Schema.org WebSite Structured Data (Google Site Name & Sitelinks Search) -->
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => 'Bandara Cakrabhuwana',
        'alternateName' => ['UPBU Kelas III Cakrabhuwana', 'Cakrabhuwana Airport', 'Bandara Cirebon'],
        'url' => url('/'),
        'potentialAction' => [
            '@type' => 'SearchAction',
            'target' => [
                '@type' => 'EntryPoint',
                'urlTemplate' => url('/search') . '?q={search_term_string}',
            ],
            'query-input' => 'required name=search_term_string',
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

    <!-- Schema.org Airport Structured Data (Google Knowledge Panel & Travel) -->
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Airport',
        'name' => 'Bandar Udara Cakrabhuwana',
        'alternateName' => ['Bandara Cakrabhuwana', 'Cakrabhuwana Airport', 'UPBU Kelas III Cakrabhuwana'],
        'iataCode' => 'CBN',
        'icaoCode' => 'WICD',
        'url' => url('/'),
        'logo' => asset('images/logo-header.png'),
        'image' => asset('images/hero/hero1.jpg'),
        'sameAs' => [
            'https://id.wikipedia.org/wiki/Bandar_Udara_Cakrabhuwana',
            'https://www.instagram.com/bandara_cakrabhuwanacirebon',
        ],
        'geo' => [
            '@type' => 'GeoCoordinates',
            'latitude' => -6.756583,
            'longitude' => 108.539964,
        ],
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Jl. Jenderal Sudirman No. 1, Kel. Kalijaga, Kec. Harjamukti',
            'addressLocality' => 'Harjamukti',
            'addressRegion' => 'Kota Cirebon, Jawa Barat',
            'postalCode' => '45144',
            'addressCountry' => 'ID',
        ],
        'openingHours' => 'Mo-Fr 08:00-16:00',
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

    <!-- Schema.org GovernmentOrganization Structured Data -->
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'GovernmentOrganization',
        'name' => 'UPBU Kelas III Cakrabhuwana',
        'alternateName' => 'Kantor UPBU Kelas III Cakrabhuwana Cirebon',
        'url' => url('/'),
        'logo' => asset('images/logo-header.png'),
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Jl. Jenderal Sudirman No. 1, Kel. Kalijaga, Kec. Harjamukti',
            'addressLocality' => 'Harjamukti',
            'addressRegion' => 'Kota Cirebon, Jawa Barat',
            'postalCode' => '45144',
            'addressCountry' => 'ID',
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

    <!-- Favicon & PWA Manifest -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo-header.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-header.png') }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#0c2d6b">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Cakrabhuwana">

    <!-- Fonts: preconnect + non-blocking asynchronous stylesheet -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
    <script>
        (function() {
            var f = document.createElement('link');
            f.rel = 'stylesheet';
            f.href = 'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap';
            document.head.appendChild(f);
        })();
    </script>
    <noscript>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
    </noscript>

    <!-- Scripts and Styles (Alpine.js bundled via app.css/app.js) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-text-main bg-surface flex flex-col min-h-screen overflow-x-hidden">

    <x-public.header :transparent="! $withHeaderPadding" />

    <main class="flex-grow {{ $withHeaderPadding ? 'pt-20 md:pt-24' : '' }}">
        {{ $slot }}
    </main>

    <x-public.footer />

    <x-public.floating-contact />

</body>
</html>
