<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BJJ India Associates | Official National Martial Arts Academy & Federation')</title>
    <meta name="description" content="@yield('meta_description', 'Official national association for Brazilian Jiu-Jitsu in India. Train the mind before training the body with certified IBJJF black belt lineage, programs, and championships.')">
    <meta name="robots" content="@yield('robots', 'index, follow')">
    <link rel="canonical" href="@yield('canonical', url()->current())">

    <!-- Open Graph -->
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="@yield('og_title', View::yieldContent('title', 'BJJ India Associates'))">
    <meta property="og:description" content="@yield('og_description', View::yieldContent('meta_description'))">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    <meta property="og:image" content="@yield('og_image', asset('assets/images/bjj1.jpg'))">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('og_title', View::yieldContent('title', 'BJJ India Associates'))">
    <meta name="twitter:description" content="@yield('og_description', View::yieldContent('meta_description'))">
    <meta name="twitter:image" content="@yield('og_image', asset('assets/images/bjj1.jpg'))">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Basic&family=Blinker:wght@400;600;700;800&family=Caveat:wght@400;600;700&family=Quattrocento+Sans:ital,wght@0,400;0,700;1,400;1,700&display=swap"
        media="print" onload="this.media='all'">
    <noscript>
        <link rel="stylesheet"
            href="https://fonts.googleapis.com/css2?family=Basic&family=Blinker:wght@400;600;700;800&family=Caveat:wght@400;600;700&family=Quattrocento+Sans:ital,wght@0,400;0,700;1,400;1,700&display=swap">
    </noscript>

    <link rel="stylesheet" href="{{ asset('assets/css/app.min.css') }}?v={{ filemtime(public_path('assets/css/app.min.css')) }}">
    @if(request()->routeIs('home'))
        <link rel="preload" as="image" href="{{ asset('assets/images/bjj1-mobile.jpg') }}" media="(max-width: 767.98px)" fetchpriority="high">
        <link rel="preload" as="image" href="{{ asset('assets/images/bjj1.jpg') }}" media="(min-width: 768px)" fetchpriority="high">
    @elseif(request()->routeIs('gyms'))
        <link rel="preload" as="image" href="{{ asset('assets/images/img5-mobile.jpg') }}" media="(max-width: 767.98px)" fetchpriority="high">
        <link rel="preload" as="image" href="{{ asset('assets/images/img5.jpg') }}" media="(min-width: 768px)" fetchpriority="high">
    @elseif(request()->routeIs('trainers'))
        <link rel="preload" as="image" href="{{ asset('assets/images/team-hero-mobile.jpg') }}" media="(max-width: 767.98px)" fetchpriority="high">
        <link rel="preload" as="image" href="{{ asset('assets/images/team-hero.jpg') }}" media="(min-width: 768px)" fetchpriority="high">
    @elseif(request()->routeIs('competitions.index'))
        <link rel="preload" as="image" href="{{ asset('assets/images/img1-mobile.jpg') }}" media="(max-width: 767.98px)" fetchpriority="high">
        <link rel="preload" as="image" href="{{ asset('assets/images/img1.jpg') }}" media="(min-width: 768px)" fetchpriority="high">
    @elseif(request()->routeIs('about'))
        <link rel="preload" as="image" href="{{ asset('assets/images/bjj4.webp') }}" fetchpriority="high">
    @elseif(request()->routeIs('courses'))
        <link rel="preload" as="image" href="{{ asset('assets/images/bjj12.jpg') }}" fetchpriority="high">
    @elseif(request()->routeIs('contact'))
        <link rel="preload" as="image" href="{{ asset('assets/images/banner.jpg') }}" fetchpriority="high">
    @endif

    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <meta name="theme-color" content="#051833">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <link rel="apple-touch-icon" href="{{ asset('assets/images/icon-192.png') }}">

    @stack('schema')
</head>

<body>
    @include('partials.header')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    <button class="bjj-back-to-top" id="bjjBackToTop" aria-label="Back to Top">&#8593;</button>
    <script src="{{ asset('assets/js/main.min.js') }}?v={{ filemtime(public_path('assets/js/main.min.js')) }}" defer></script>
    @stack('scripts')
</body>

</html>
