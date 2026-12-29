@props([
    'meta' => null,
])

@php
    $meta = $meta ?? \App\Support\Seo::forCurrentRoute();
@endphp

<title>{{ $meta['title'] }}</title>
<meta name="description" content="{{ $meta['description'] }}">
@if (filled($meta['keywords']))
    <meta name="keywords" content="{{ $meta['keywords'] }}">
@endif
<meta name="robots" content="{{ $meta['robots'] }}">
<link rel="canonical" href="{{ $meta['canonical'] }}">

<meta name="theme-color" content="{{ $meta['theme_color'] }}">
<meta name="author" content="{{ $meta['site_name'] }}">
<meta name="application-name" content="{{ $meta['site_name'] }}">

@if (filled($meta['google_site_verification'] ?? null))
    <meta name="google-site-verification" content="{{ $meta['google_site_verification'] }}">
@endif

{{-- Open Graph --}}
<meta property="og:type" content="{{ $meta['og_type'] }}">
<meta property="og:title" content="{{ $meta['og_title'] }}">
<meta property="og:description" content="{{ $meta['og_description'] }}">
<meta property="og:url" content="{{ $meta['og_url'] }}">
<meta property="og:site_name" content="{{ $meta['og_site_name'] }}">
<meta property="og:image" content="{{ $meta['og_image'] }}">
<meta property="og:image:alt" content="{{ $meta['og_title'] }}">
<meta property="og:locale" content="{{ $meta['og_locale'] }}">
@foreach ($meta['og_locale_alternate'] as $alternate)
    <meta property="og:locale:alternate" content="{{ $alternate }}">
@endforeach

{{-- Twitter --}}
<meta name="twitter:card" content="{{ $meta['twitter_card'] }}">
@if (filled($meta['twitter_site']))
    <meta name="twitter:site" content="{{ $meta['twitter_site'] }}">
@endif
<meta name="twitter:title" content="{{ $meta['twitter_title'] }}">
<meta name="twitter:description" content="{{ $meta['twitter_description'] }}">
<meta name="twitter:image" content="{{ $meta['twitter_image'] }}">

{{-- Favicons --}}
<link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
<link rel="icon" href="{{ asset('images/62icon.svg') }}" type="image/svg+xml" sizes="any">
<link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.svg') }}">
<link rel="manifest" href="{{ asset('site.webmanifest') }}">

{{-- JSON-LD --}}
@foreach ($meta['json_ld'] as $graph)
    <script type="application/ld+json">{!! json_encode($graph, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}</script>
@endforeach
