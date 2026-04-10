<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- ── SEO Meta ──────────────────────────────────────── --}}
    @php
        $siteName = app(\App\Services\SiteSettingService::class)->get('site_name', config('app.name'));
        $metaTitle = ($seoMeta['meta_title'] ?? null)
            ? $seoMeta['meta_title'] . ' — ' . $siteName
            : $siteName;
    @endphp

    <title>{{ $metaTitle }}</title>

    @if(!empty($seoMeta['meta_description']))
    <meta name="description" content="{{ $seoMeta['meta_description'] }}">
    @endif

    @if(!empty($seoMeta['meta_keywords']))
    <meta name="keywords" content="{{ $seoMeta['meta_keywords'] }}">
    @endif

    <meta name="robots" content="{{ $seoMeta['robots'] ?? 'index,follow' }}">

    {{-- Canonical --}}
    <link rel="canonical" href="{{ $seoMeta['canonical_url'] ?? url()->current() }}">

    {{-- ── Open Graph ─────────────────────────────────────── --}}
    <meta property="og:type" content="{{ $seoMeta['og_type'] ?? 'website' }}">
    <meta property="og:title" content="{{ $seoMeta['og_title'] ?? $metaTitle }}">
    <meta property="og:description" content="{{ $seoMeta['og_description'] ?? ($seoMeta['meta_description'] ?? '') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="{{ $siteName }}">
    @if(!empty($seoMeta['og_image']))
    <meta property="og:image" content="{{ $seoMeta['og_image'] }}">
    <meta property="og:image:alt" content="{{ $seoMeta['og_title'] ?? $metaTitle }}">
    @endif

    {{-- ── Twitter Card ───────────────────────────────────── --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoMeta['og_title'] ?? $metaTitle }}">
    <meta name="twitter:description" content="{{ $seoMeta['og_description'] ?? ($seoMeta['meta_description'] ?? '') }}">
    @if(!empty($seoMeta['og_image']))
    <meta name="twitter:image" content="{{ $seoMeta['og_image'] }}">
    @endif

    {{-- ── JSON-LD Schema ─────────────────────────────────── --}}
    @if(!empty($schema))
    <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}</script>
    @endif

    {{-- ── Google Search Console verification ────────────── --}}
    @php $gsc = app(\App\Services\SiteSettingService::class)->get('google_search_console'); @endphp
    @if($gsc)
    <meta name="google-site-verification" content="{{ $gsc }}">
    @endif

    {{-- ── Sitemap link ─────────────────────────────────── --}}
    <link rel="sitemap" type="application/xml" href="{{ route('sitemap') }}">

    {{-- ── Fonts & Assets ──────────────────────────────────── --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:ital,wght@0,400..700;1,400..700&family=Geist:wght@100..900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('head')
</head>
<body class="bg-white text-gray-900 dark:bg-neutral-900 dark:text-white font-[Geist]">

    {{-- ── Navigation ──────────────────────────────────────── --}}
    @include('public.components.navbar')

    {{-- ── Main Content ─────────────────────────────────────── --}}
    <main class="min-h-screen">
        {{ $slot }}
    </main>

    {{-- ── Footer ──────────────────────────────────────────── --}}
    @include('public.components.footer')

    {{-- ── Google Analytics ──────────────────────────────── --}}
    @php $gaId = app(\App\Services\SiteSettingService::class)->get('google_analytics_id'); @endphp
    @if($gaId && app()->isProduction())
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $gaId }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '{{ $gaId }}');
    </script>
    @endif

    @stack('scripts')
</body>
</html>
