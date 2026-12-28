@extends('admin.layout')
@section('title', __('admin.global_seo'))
@section('content')
<div class="container-lg py-4 py-md-5">
    <div class="row">
        <div class="col-lg-8">
            <a href="{{ route('admin.seo.index') }}">← {{ __('seo.pages') }}</a>
            <h1 class="mt-2">{{ __('admin.global_seo') }}</h1>
            <p><a href="{{ route('search.sitemap') }}" target="_blank" rel="noopener">{{ __('admin.sitemap') }} ↗</a> · <a href="{{ route('search.robots') }}" target="_blank" rel="noopener">robots.txt ↗</a></p>
            @if (session('status'))<p class="alert alert-success" role="status">{{ session('status') }}</p>@endif
            @if ($errors->any())
                <ul class="alert alert-danger mb-3 ps-4" role="alert">
                    @foreach ($errors->all() as $message)<li>{{ $message }}</li>@endforeach
                </ul>
            @endif
            <form class="bg-white border rounded-3 p-4" method="post" action="{{ route('admin.search.update') }}">
                @csrf
                @method('PUT')
                <label class="d-block mb-3">
                    <span class="form-label">{{ __('seo.verification') }}</span>
                    <input class="form-control" name="verification" value="{{ old('verification', $settings['verification']) }}" maxlength="150">
                </label>
                <label class="d-block mb-3">
                    <span class="form-label">{{ __('seo.measurement_id') }}</span>
                    <input class="form-control" name="measurement_id" placeholder="G-XXXXXXXXXX" value="{{ old('measurement_id', $settings['measurement_id']) }}" maxlength="22">
                </label>
                @include('admin.cms.image-picker', ['name' => 'image_id', 'selected' => old('image_id', $settings['image_id']), 'label' => __('seo.global_image')])
                <label class="d-block my-3" id="redirects">
                    <span class="form-label">{{ __('admin.redirects') }}</span>
                    <textarea class="form-control font-monospace" name="redirects" rows="6" maxlength="12000" spellcheck="false" placeholder="/blo/ = bn:blog" aria-describedby="redirect-help">{{ old('redirects', $redirects) }}</textarea>
                    <span class="form-text" id="redirect-help">{{ __('seo.redirect_help') }}</span>
                </label>
                <button class="btn btn-primary">{{ __('seo.save') }}</button>
            </form>
        </div>
    </div>
</div>
@endsection
