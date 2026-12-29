<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <x-seo />

    <style>[x-cloak]{display:none!important}</style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-beige-100 font-sans text-black-500 antialiased">
    <x-site-header />

    <div class="flex-1">
        @yield('content')
    </div>

    <x-site-footer />
</body>
</html>
