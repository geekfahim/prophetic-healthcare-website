@php($withPhoto = ($serviceActions ?? false) || ! empty($cmsSnapshot['hero_image']) || isset($heroPhoto) || in_array($page, ['about', 'contact', 'blog', 'branches', 'faq'], true))
<section @include('pages.cms-style', ['slot' => 'hero']) class="phero">
    @include('pages.hero-particles')
    <div @class(['wrap', 'page-intro' => $withPhoto])>
        <div>
            <div class="crumb">
                <a href="{{ route('home') }}">{{ __('nav.home') }}</a>
                <span aria-hidden="true">/</span>
                @if ($serviceActions ?? false)
                    <a href="{{ route('home') }}#services">{{ __('nav.services') }}</a>
                    <span aria-hidden="true">/</span>
                @endif
                {{ $customTitle ?: $copy('nav.'.$page) }}
            </div>
            <h1>{{ $title }}</h1>
            @if ($description !== '')<p>{{ $description }}</p>@endif
            @if ($serviceActions ?? false)
                <div class="service-hero-actions">
                    <a class="btn btn-mint" href="{{ route('contact', ['service' => $page]) }}#bookForm">@include('pages.button-icon', ['icon' => 'calendar']) {{ $copy($page.'.book_appointment') }}</a>
                    <a class="btn btn-ghost" href="#service-overview">@include('pages.button-icon', ['icon' => 'down']) {{ $copy('detail.learn_more') }}</a>
                </div>
            @endif
            @yield('page-hero-actions')
        </div>
        @if (($serviceActions ?? false) && empty($cmsSnapshot['hero_image']))
            <div class="service-hero-illustration" aria-hidden="true">
                <img src="{{ asset('images/pages/'.$page.'-hero.webp') }}" width="900" height="675" alt="" fetchpriority="high">
            </div>
        @elseif ($withPhoto)
            <div class="page-photo">
                <img src="{{ ($cmsSnapshot['hero_image'] ?? null) ? route('media.image', $cmsSnapshot['hero_image']) : asset($heroPhoto ?? 'images/pages/'.$page.'.webp') }}" alt="{{ $cmsHeroAlt ?? '' }}" width="760" height="504" fetchpriority="high">
            </div>
        @endif
    </div>
</section>
