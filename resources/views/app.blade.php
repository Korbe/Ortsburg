@php($seo = \App\Support\Seo::meta($page['component'] ?? null))
<!DOCTYPE html>
<html lang="de-AT">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title inertia>{{ $seo['title'] }}</title>
        <meta name="description" content="{{ $seo['description'] }}">
        <meta name="robots" content="{{ $seo['robots'] }}">
        @if ($seo['canonical'])
            <link rel="canonical" href="{{ $seo['canonical'] }}">
        @endif
        <meta name="author" content="{{ config('gasthaus.name') }}">
        <meta name="geo.region" content="AT-2">
        <meta name="geo.placename" content="{{ config('gasthaus.contact.city') }}, Gailtal">
        @if (config('gasthaus.seo.geo'))
            <meta name="geo.position" content="{{ config('gasthaus.seo.geo.lat') }};{{ config('gasthaus.seo.geo.lng') }}">
        @endif

        {{-- Vorschau für Facebook, WhatsApp, Signal & Co. --}}
        <meta property="og:type" content="restaurant">
        <meta property="og:site_name" content="{{ config('gasthaus.name') }}">
        <meta property="og:locale" content="de_AT">
        <meta property="og:title" content="{{ $seo['title'] }}">
        <meta property="og:description" content="{{ $seo['description'] }}">
        <meta property="og:url" content="{{ $seo['canonical'] ?? url()->current() }}">
        <meta property="og:image" content="{{ asset('images/og-image.jpg') }}">
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
        <meta property="og:image:alt" content="Logo Gasthaus Ortsburg Vorderberg">
        <meta name="twitter:card" content="summary_large_image">

        {{-- Icons --}}
        <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48">
        <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
        <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
        <link rel="manifest" href="{{ asset('site.webmanifest') }}">
        <meta name="theme-color" content="#3a2414">

        {{-- Für KI-Assistenten (https://llmstxt.org) --}}
        <link rel="alternate" type="text/markdown" href="{{ url('/llms.txt') }}" title="llms.txt">

        @if (($page['component'] ?? null) === 'Home')
            <link rel="preload" as="image" href="/images/logo-ortsburg.webp?v=4" fetchpriority="high">
            <script type="application/ld+json">{!! json_encode(\App\Support\Seo::schema(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
        @endif

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <x-inertia::head />
    </head>
    <body class="antialiased">
        <x-inertia::app />
    </body>
</html>
