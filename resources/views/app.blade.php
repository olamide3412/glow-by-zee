<!DOCTYPE html>
<html lang="en-GB">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#713346">
    <meta name="author" content="GlowByZee Aesthetics Clinic">
    <meta name="format-detection" content="telephone=yes">

    @php
        try {
            $siteName = \App\Models\Setting::get('company_name', 'GlowByZee Aesthetics Clinic') ?: 'GlowByZee Aesthetics Clinic';
        } catch (\Throwable $e) {
            $siteName = 'GlowByZee Aesthetics Clinic';
        }
        $metaTitle = $meta['title'] ?? "{$siteName} | Beauty, Aesthetics & Wellness in the UK";
        $metaDesc = $meta['description'] ?? 'Enhancing Beauty. Inspiring Confidence. Creating Your Glow. A welcoming destination for personalised beauty, skin and wellness experiences in the United Kingdom.';
        $metaKeywords = $meta['keywords'] ?? 'GlowByZee Aesthetics Clinic, GlowByZee, beauty clinic UK, aesthetics clinic United Kingdom, facial therapy, wood therapy, cavitation, body contouring, lymphatic drainage, skin booster, wellness UK';
        $metaRobots = $meta['robots'] ?? 'index, follow';
        $metaImage = $meta['image'] ?? $meta['ogImage'] ?? asset('images/og-default.jpg');
        $metaType = $meta['type'] ?? $meta['ogType'] ?? 'website';
        $metaCanonical = $meta['canonical'] ?? url()->current();
        $metaJsonLd = $meta['jsonLd'] ?? [];

        try {
            $siteBaseUrl = \App\Services\Seo\JsonLdBuilder::getBaseUrl();
            $siteJsonLd = [
                \App\Services\Seo\JsonLdBuilder::website(),
                \App\Services\Seo\JsonLdBuilder::localBusiness(),
            ];
        } catch (\Throwable $e) {
            $siteBaseUrl = rtrim((string) config('app.url', url('/')), '/');
            $siteJsonLd = [];
        }
    @endphp

    <title inertia>{{ $metaTitle }}</title>
    <meta head-key="description" name="description" content="{{ $metaDesc }}">
    <meta head-key="keywords" name="keywords" content="{{ $metaKeywords }}">
    <meta head-key="robots" name="robots" content="{{ $metaRobots }}">

    <link head-key="canonical" rel="canonical" href="{{ $metaCanonical }}">
    <link head-key="hreflang-gb" rel="alternate" hreflang="en-GB" href="{{ $metaCanonical }}">
    <link head-key="hreflang-default" rel="alternate" hreflang="x-default" href="{{ $metaCanonical }}">

    <!-- Open Graph -->
    <meta head-key="og:type" property="og:type" content="{{ $metaType }}">
    <meta head-key="og:site_name" property="og:site_name" content="{{ $siteName }}">
    <meta head-key="og:locale" property="og:locale" content="en_GB">
    <meta head-key="og:title" property="og:title" content="{{ $metaTitle }}">
    <meta head-key="og:description" property="og:description" content="{{ $metaDesc }}">
    <meta head-key="og:url" property="og:url" content="{{ $metaCanonical }}">
    <meta head-key="og:image" property="og:image" content="{{ $metaImage }}">
    <meta head-key="og:image:width" property="og:image:width" content="1200">
    <meta head-key="og:image:height" property="og:image:height" content="630">
    <meta head-key="og:image:alt" property="og:image:alt" content="{{ $metaTitle }}">

    <!-- Twitter / X Card -->
    <meta head-key="twitter:card" name="twitter:card" content="summary_large_image">
    <meta head-key="twitter:title" name="twitter:title" content="{{ $metaTitle }}">
    <meta head-key="twitter:description" name="twitter:description" content="{{ $metaDesc }}">
    <meta head-key="twitter:image" name="twitter:image" content="{{ $metaImage }}">

    <!-- Sitemap discovery -->
    <link rel="sitemap" type="application/xml" title="Sitemap" href="{{ $siteBaseUrl }}/sitemap.xml">

    <!-- Site-wide JSON-LD Structured Data -->
    @if(!empty($siteJsonLd))
        <script type="application/ld+json">{!! json_encode($siteJsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endif

    <!-- Page-specific JSON-LD Structured Data (SSR for crawlers) -->
    @if(!empty($metaJsonLd))
        <script head-key="page-jsonld" type="application/ld+json">{!! json_encode($metaJsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endif

    <!-- Icons -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @inertiaHead
    @routes
</head>

<body class="font-sans antialiased bg-white text-[#2B2226]">
    @inertia
</body>

</html>
