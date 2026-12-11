<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <meta name="theme-color" content="#f7f4ec">
    <script src="{{ asset('theme-init.js') }}"></script>
    <title>@yield('title', __('gallery.home')) · Gallery Desk</title>
    <link rel="icon" href="{{ asset('icon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('gallery.css') }}">
    <script src="{{ asset('gallery.js') }}" defer></script>
</head>
<body>
    @php
        $locale = app()->getLocale();
        $currentRoute = request()->route();
        $location = $currentRoute?->getName() ?? 'gallery.index';
        $routeValues = $currentRoute?->parameters() ?? [];
    @endphp
    <a class="skip-link" href="#main">{{ __('gallery.skip') }}</a>
    <header class="site-header">
        <div class="shell header-inner">
            <a class="brand" href="{{ route('gallery.index', ['locale' => $locale]) }}">
                <span><x-symbol name="arch" /></span>Gallery Desk
            </a>
            <nav class="main-nav" aria-label="{{ __('gallery.main_nav') }}">
                <a href="{{ route('gallery.index', ['locale' => $locale]) }}" @if(request()->routeIs('gallery.*')) aria-current="page" @endif>{{ __('gallery.home') }}</a>
                <a href="{{ route(auth()->check() ? 'studio.index' : 'login', ['locale' => $locale]) }}" @if(request()->routeIs('studio.*', 'login')) aria-current="page" @endif>{{ __('gallery.studio') }}</a>
            </nav>
            <div class="header-tools">
                <nav class="languages" aria-label="{{ __('gallery.language') }}">
                    @foreach(['tr' => 'Türkçe', 'en' => 'English'] as $language => $label)
                        <a lang="{{ $language }}" hreflang="{{ $language }}"
                            href="{{ route($location, ['locale' => $language] + $routeValues + request()->only(['status', 'language', 'artwork', 'page'])) }}"
                            @if($locale === $language) aria-current="page" @endif>{{ $label }}</a>
                    @endforeach
                </nav>
                <button id="theme-toggle" class="theme-toggle" type="button" hidden
                    aria-label="{{ __('gallery.theme_to_dark') }}" title="{{ __('gallery.theme_to_dark') }}"
                    data-to-dark="{{ __('gallery.theme_to_dark') }}" data-to-light="{{ __('gallery.theme_to_light') }}">
                    <span class="theme-icon theme-icon-dark"><x-symbol name="moon" /></span>
                    <span class="theme-icon theme-icon-light"><x-symbol name="sun" /></span>
                </button>
                @auth
                    <form method="post" action="{{ route('studio.logout', ['locale' => $locale]) }}">
                        @csrf
                        <button class="logout" type="submit">{{ __('gallery.logout') }}</button>
                    </form>
                @endauth
            </div>
        </div>
    </header>
    <main id="main" tabindex="-1" class="shell @yield('main-class')">
        @if(session('status'))
            <p class="message" role="status"><x-symbol name="check" />{{ session('status') }}</p>
        @endif
        @yield('content')
    </main>
    <footer class="site-footer">
        <div class="shell footer-inner"><a href="{{ route('gallery.index', ['locale' => $locale]) }}">Gallery Desk</a><span>{{ __('gallery.footer') }}</span></div>
    </footer>
</body>
</html>
