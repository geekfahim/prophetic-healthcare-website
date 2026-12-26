<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>@yield('title') · {{ config('prophetic.name') }}</title>
    @vite('resources/admin/admin.js', 'build/admin')
    @stack('head')
</head>
<body>
    @auth('admin')
        @include('admin.navigation')
    @endauth
    <main>@yield('content')</main>
</body>
</html>
