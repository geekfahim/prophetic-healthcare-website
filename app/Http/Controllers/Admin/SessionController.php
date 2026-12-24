<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class SessionController extends Controller
{
    public function create(Request $request): Response
    {
        $prefill = app()->environment('local')
            && config('admin.login_prefill') === true
            && in_array($request->server('REMOTE_ADDR'), ['127.0.0.1', '::1'], true)
            && in_array($request->getHost(), ['localhost', '127.0.0.1', '[::1]', 'prophetic-healthcare.test'], true)
            && ! $request->headers->has('X-Forwarded-For')
            && ! $request->headers->has('Forwarded');

        return response()->view('admin.login', [
            'email' => $prefill ? config('admin.seed.email') : null,
            'password' => $prefill ? config('admin.seed.password') : null,
        ])->header('Cache-Control', 'private, no-store');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        if (! Auth::guard('admin')->attempt($request->validated())) {
            return to_route('admin.login')->withErrors(['email' => __('admin.invalid')])->onlyInput('email');
        }

        $request->session()->regenerate();

        return to_route('admin.dashboard');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('admin.login');
    }
}
