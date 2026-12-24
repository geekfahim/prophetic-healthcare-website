@extends('admin.layout')
@section('title', __('admin.dashboard'))
@section('content')
<div class="container-xxl py-5">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-5">
        <div>
            <h1>{{ __('admin.dashboard') }}</h1>
            <p class="text-body-secondary mb-0 text-break">{{ __('admin.signed_in') }} <strong>{{ auth('admin')->user()->name }}</strong></p>
        </div>
        <a class="btn btn-primary" href="{{ route('home', app()->getLocale()) }}" target="_blank" rel="noopener">
            {{ __('admin.view') }} <i class="bi bi-arrow-up-right ms-2" aria-hidden="true"></i>
        </a>
    </div>
    <h2 class="h5 mb-3">{{ __('admin.public') }}</h2>
    <div class="row g-3">
        @foreach (['home' => 'house', 'about' => 'people', 'ruqyah' => 'book', 'hijama' => 'droplet', 'branches' => 'geo-alt', 'contact' => 'telephone'] as $page => $icon)
            <div class="col-md-6 col-xl-4">
                <div class="preview-link rounded-3 d-flex align-items-center p-3 gap-3">
                    <i class="bi bi-{{ $icon }}" aria-hidden="true"></i>
                    <strong class="me-auto">{{ __('admin.'.$page) }}</strong>
                    @foreach (['bn' => 'বাংলা', 'en' => 'English'] as $code => $label)
                        <a lang="{{ $code }}" href="{{ route($page, $code) }}" target="_blank" rel="noopener"
                           aria-label="{{ __('admin.'.$page).' · '.$label }}">{{ $label }}</a>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
