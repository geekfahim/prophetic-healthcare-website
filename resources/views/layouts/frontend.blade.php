<!doctype html>
<html lang="{{ $locale }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    @include('pages.metadata')
    <link rel="canonical" href="{{ $canonical }}">
    @if (count($alternates) > 1)
        @foreach ($alternates + ['x-default' => $alternates[config('prophetic.default_locale')] ?? reset($alternates)] as $tag => $href)
            <link rel="alternate" hreflang="{{ $tag }}" href="{{ $href }}">
        @endforeach
    @endif
    @if ($indexable)
        @include('pages.structured-data')
    @endif
    @if (! $cmsPreview && $searchSettings['verification'])
        <meta name="google-site-verification" content="{{ $searchSettings['verification'] }}">
    @endif
    @if (! $cmsPreview && $page !== 'survey' && $searchSettings['measurement_id'])
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $searchSettings['measurement_id'] }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag() { dataLayer.push(arguments); }
            gtag('js', new Date());
            gtag('config', @json($searchSettings['measurement_id']), {
                page_location: @json($canonical),
                page_referrer: ''
            });
        </script>
    @endif
    <link rel="icon" href="{{ asset('frontend/assets/favicon.png') }}">
    <link rel="preload" href="{{ asset('frontend/fonts/hind-siliguri-400-94d21abab9ce.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('frontend/css/style.css') }}?v={{ filemtime(public_path('frontend/css/style.css')) }}">
    @foreach (['vendor/gsap.min', 'vendor/ScrollTrigger.min', 'vendor/SplitText.min', 'vendor/lenis.min', 'site', 'motion', 'cursor'] as $script)
        <script src="{{ asset('frontend/js/'.$script.'.js') }}{{ $script === 'site' ? '?v='.filemtime(public_path('frontend/js/site.js')) : '' }}" defer></script>
    @endforeach
    <script defer src="{{ asset('frontend/js/pointer-motion.js') }}?v={{ filemtime(public_path('frontend/js/pointer-motion.js')) }}"></script>
    @if ($welcomeAudio ?? null)
        <script defer src="{{ asset('frontend/js/home-greeting.js') }}?v={{ filemtime(public_path('frontend/js/home-greeting.js')) }}"></script>
    @endif
    @stack('head')
</head>
<body id="page-top">
@php
    $layoutLabel = fn ($key) => \App\Services\SiteLayout::label($siteLayout['labels'][$key] ?? [], $locale, config('site-layout.labels.'.$key));
    $menuLabel = fn ($item) => \App\Services\SiteLayout::label($item['labels'], $locale, $item['translation']);
    $mainMenu = collect(\App\Services\SiteLayout::menu($siteLayout, 'main'))->where('hidden', false);
    $serviceMenu = collect(\App\Services\SiteLayout::menu($siteLayout, 'services'))->where('hidden', false);
    $footerMenu = collect(\App\Services\SiteLayout::menu($siteLayout, 'footer_links'))->where('hidden', false);
    $footerUrls = ['about' => route('about'), 'services' => route('home').'#services', 'faq' => route('faq'), 'experiences' => route('home').'#experiences'];
    $logo = empty($siteLayout['logo']) ? asset('frontend/assets/logo.png') : route('media.image', $siteLayout['logo']);
@endphp
{{--<a class="skip" href="#main">{{ __('ui.skip') }}</a>--}}
<div class="topbar" @include('pages.cms-style', ['appearance' => $siteLayout['appearance']['topbar'] ?? []])><div class="wrap">
    <div class="grp">
        <a class="contact-icon" href="{{ route('branches') }}">@include('pages.location-icon') {{ __('ui.dhaka') }} · {{ __('ui.gazipur') }}</a>
        <a class="contact-icon" href="tel:{{ $phone }}">@include('pages.phone-icon') {{ $displayPhone }}</a>
    </div>
    <div class="lang">
        @foreach (['bn' => 'বাংলা', 'en' => 'English'] as $code => $label)
            <a lang="{{ $code }}" data-set="{{ $code }}" href="{{ $pageUrl($code, request()->query()) }}">{{ $label }}</a>
        @endforeach
    </div>
</div></div>
<header class="site" @include('pages.cms-style', ['appearance' => $siteLayout['appearance']['header'] ?? []])><div class="wrap">
    <a class="brand" href="{{ route('home') }}">
        <img src="{{ $logo }}" alt="{{ $brand }}" width="1024" height="320">
    </a>
    <nav class="main" id="nav" data-lenis-prevent>
        @foreach ($mainMenu as $entry)
            @php($item = $entry['key'])
            @if ($item === 'services')
                @if ($serviceMenu->isNotEmpty())
                    <details class="services-menu">
                        <summary>{{ $menuLabel($entry) }}</summary>
                        <div class="service-links">
                            @foreach ($serviceMenu as $service)
                                @php($key = $service['key'])
                                <a href="{{ $services[$key] }}" @if ($page === $key) aria-current="page" @endif>{{ $menuLabel($service) }}</a>
                            @endforeach
                        </div>
                    </details>
                @endif
            @else
                <a href="{{ route($item) }}" @if ($page === $item) class="on" aria-current="page" @endif>{{ $menuLabel($entry) }}</a>
            @endif
        @endforeach
    </nav>
    <a class="btn btn-primary cta-h" href="{{ route('contact') }}#bookForm">@include('pages.button-icon', ['icon' => 'calendar']) {{ $layoutLabel('book') }}</a>
    <button class="burger" id="burger" aria-label="{{ __('ui.menu') }}" aria-controls="nav" aria-expanded="false"><span></span><span></span><span></span></button>
</div></header>
<main id="main">
    @if (session('ok'))
        <p class="notice" role="status">{{ session('ok') }}</p>
    @endif
    @if ($cmsPreview)
        <div class="notice" role="status">{{ __('cms.preview_banner') }}</div>
    @endif
    @yield('content')
    @foreach ($cmsSnapshot['sections'] ?? [] as $section)
        @if (! $section['hidden'] && config('cms.sections.'.$section['type']))
            @include(config('cms.sections.'.$section['type'].'.view'), ['section' => $section])
        @endif
    @endforeach
</main>
<footer class="site" @include('pages.cms-style', ['appearance' => $siteLayout['appearance']['footer'] ?? []])><div class="wrap">
    <div class="fgrid">
        <div>
            <img class="fl" src="{{ $logo }}" alt="{{ $brand }}">
            <p>{{ $layoutLabel('footer_contact') }}</p>
            <a class="contact-icon" href="tel:{{ $phone }}">@include('pages.phone-icon') {{ $displayPhone }}</a>
            @if ($siteEmail)
                <p style="overflow-wrap:anywhere"><a href="mailto:{{ $siteEmail }}">{{ $siteEmail }}</a></p>
            @endif
            @foreach (['facebook' => 'Facebook', 'youtube' => 'YouTube'] as $platform => $label)
                @if ($social[$platform])
                    <p><a href="{{ $social[$platform] }}" target="_blank" rel="noopener noreferrer">{{ $label }} ↗</a></p>
                @endif
            @endforeach
        </div>
        <div><h4>{{ $layoutLabel('footer_links') }}</h4><ul>
            @foreach ($footerMenu as $entry)
                <li><a href="{{ $footerUrls[$entry['key']] }}">{{ $menuLabel($entry) }}</a></li>
            @endforeach
        </ul></div>
        <div><h4><a href="{{ route('branches') }}">{{ $layoutLabel('footer_branches') }}</a></h4><ul>
            @foreach ($branches as $slug => $branch)
                <li><a class="contact-icon" href="{{ route('branches') }}#{{ $slug }}">@include('pages.location-icon') {{ __('nav.'.$slug) }}</a><p>{{ $branch['address'][$locale] }}</p></li>
            @endforeach
            <li><a href="{{ route('contact') }}">{{ $layoutLabel('footer_contact_link') }}</a></li>
        </ul></div>
        <div><h4>{{ $layoutLabel('footer_policies') }}</h4><ul>
            @foreach (['privacy', 'terms', 'disclaimer'] as $item)
                <li><a href="{{ route($item) }}">{{ $layoutLabel('footer_'.$item) }}</a></li>
            @endforeach
        </ul></div>
    </div>
    <div class="copy">
        <span>© {{ date('Y') }} {{ $brand }}</span>
        <span>{{ __('footer.developed_by') }} <a class="developer-credit" href="https://softocraft.com/">Softocraft</a></span>
        <span class="footer-disclaimer">{{ config('prophetic.disclaimer.'.$locale) }}</span>
    </div>
</div></footer>
<div class="floating-actions">
    @if ($welcomeAudio ?? null)
        @include('pages.welcome-audio')
    @endif
    <a href="#page-top" class="back-top" hidden aria-label="{{ __('ui.back_top') }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20V4m-7 7 7-7 7 7"/></svg>
    </a>
    <a href="{{ $whatsapp }}" class="chat-link" aria-label="{{ __('home.chat_on_whatsapp') }}">@include('pages.wa-icon')</a>
</div>
<nav class="quick-actions" aria-label="{{ $layoutLabel('footer_contact') }}">
    <a class="call" href="tel:{{ $phone }}">@include('pages.phone-icon') {{ $layoutLabel('mobile_call') }}</a>
    <a class="whatsapp" href="{{ $whatsapp }}">@include('pages.wa-icon') {{ $layoutLabel('mobile_whatsapp') }}</a>
    <a class="book-link" href="{{ route('contact') }}#bookForm">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <rect x="3" y="5" width="18" height="16" rx="3"/><path d="M7 3v4m10-4v4M3 10h18m-12 5 2 2 4-4"/>
        </svg>
        {{ $layoutLabel('mobile_book') }}
    </a>
</nav>
</body>
</html>
