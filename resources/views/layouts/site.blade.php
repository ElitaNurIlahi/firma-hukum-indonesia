@php
    $locale = app()->getLocale();
    $pageTitle = trim($__env->yieldContent('title'));
    $headerTheme = trim($__env->yieldContent('header_theme')) ?: 'light';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', $locale) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="description" content="@yield('description', __('portal.meta.description'))">
    <meta name="theme-color" content="#0a0a0b">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $pageTitle !== '' ? $pageTitle.' — '.$brandName : $brandName.' — '.__('portal.meta.tagline') }}</title>

    @foreach (LaravelLocalization::getSupportedLanguagesKeys() as $code)
        <link rel="alternate" hreflang="{{ $code }}" href="{{ LaravelLocalization::getLocalizedURL($code, null, [], true) }}">
    @endforeach

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=instrument-serif:400,400i|plus-jakarta-sans:400,500,600,700|jetbrains-mono:400,500,600&display=swap">

    <script>
        (() => {
            const root = document.documentElement;
            if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                root.classList.add('motion');
                try {
                    if (!sessionStorage.getItem('fhi-visited')) {
                        root.classList.add('first-visit');
                        sessionStorage.setItem('fhi-visited', '1');
                    }
                } catch (error) {}
            }
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-svh" data-search-url="{{ route('search') }}" data-locale="{{ $locale }}">
    <div class="preloader" aria-hidden="true">
        <div class="grid justify-items-center gap-5">
            <span class="mono text-[0.68rem] uppercase tracking-[0.3em] text-white/60">{{ $brandName }}</span>
            <span class="preloader-line"></span>
        </div>
    </div>

    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[90] focus:bg-paper focus:px-4 focus:py-3 focus:text-sm focus:font-semibold">
        {{ __('portal.a11y.skip') }}
    </a>

    @include('partials.header', ['theme' => $headerTheme])
    @include('partials.mega-menu')
    @include('partials.command-palette')
    @include('partials.drawer')

    <main id="main" tabindex="-1" class="outline-none">
        @yield('content')
    </main>

    @include('partials.footer')
</body>
</html>
