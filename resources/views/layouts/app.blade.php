<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('prophetic.name'))</title>
    <meta name="description" content="@yield('description', config('prophetic.disclaimer.bn'))">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', config('prophetic.name'))">
    <meta property="og:type" content="website">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
</head>
<body>
<a class="skip" href="#content">মূল অংশে যান</a>

<header class="header">
    <div class="wrap">
        <a class="brand" href="{{ route('home') }}" aria-label="{{ config('prophetic.name') }}">
            {{ config('prophetic.name_bn') }}
        </a>
        <button class="burger" aria-expanded="false" aria-controls="nav">মেনু</button>
        <nav id="nav" class="nav">
            <a href="{{ route('home') }}" @class(['on' => request()->routeIs('home')])>Home</a>
            <a href="{{ route('contact') }}" @class(['on' => request()->routeIs('contact')])>Contact</a>
        </nav>
        <a class="btn btn-gold head-cta" href="{{ route('contact') }}">Contact</a>
    </div>
</header>

<main id="content">@yield('content')</main>

<footer class="footer">
    <div class="wrap grid">
        <div>
            <strong class="fname">{{ config('prophetic.name') }}</strong>
            <p>{{ config('prophetic.name_bn') }}</p>
            <p class="small">{{ config('prophetic.disclaimer.bn') }}</p>
        </div>
        @if (config('prophetic.email') || config('prophetic.social.facebook') || config('prophetic.social.youtube'))
            <div>
                <h4>যোগাযোগ</h4>
                <ul>
                    @if (config('prophetic.email'))
                        <li>ইমেইল: <a href="mailto:{{ config('prophetic.email') }}">{{ config('prophetic.email') }}</a></li>
                    @endif
                    @if (config('prophetic.social.facebook'))
                        <li><a href="{{ config('prophetic.social.facebook') }}">Facebook</a></li>
                    @endif
                    @if (config('prophetic.social.youtube'))
                        <li><a href="{{ config('prophetic.social.youtube') }}">YouTube</a></li>
                    @endif
                </ul>
            </div>
        @endif
    </div>
    <div class="wrap copy">
        <span>© {{ date('Y') }} {{ config('prophetic.name') }}</span>
    </div>
</footer>

<script src="{{ asset('js/site.js') }}" defer></script>
</body>
</html>
