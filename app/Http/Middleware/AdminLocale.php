<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->query('lang');
        if (in_array($locale, config('prophetic.locales'), true)) {
            $request->session()->put('admin_locale', $locale);
        }
        app()->setLocale($request->session()->get('admin_locale', config('prophetic.default_locale')));

        return $next($request);
    }
}
