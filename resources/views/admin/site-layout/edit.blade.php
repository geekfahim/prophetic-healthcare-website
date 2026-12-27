@extends('admin.layout')
@section('title', __('site-layout.title'))
@section('content')
<div class="container-xl py-4 py-md-5">
    <h1 class="mb-4">{{ __('site-layout.title') }}</h1>
    @if (! $ready)
        <div class="alert alert-warning" role="alert">{{ __('settings.pending') }}</div>
    @else
        @if (session('status'))
            <div class="alert alert-success" role="status">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
        <div class="row g-4 align-items-start">
            <form id="cms-editor" method="post" action="{{ route('admin.layout.update') }}" class="col-xl-6">
                @csrf
                @method('PUT')
                <div class="bg-white border rounded-3 p-3 p-md-4">
                    <details class="border-bottom pb-3 mb-3">
                        <summary class="h5">{{ __('cms.appearance') }}</summary>
                        <p class="text-body-secondary">{{ __('cms.color_hint') }}</p>
                        @foreach (['topbar', 'header', 'footer'] as $region)
                            <fieldset class="border rounded-3 p-3 mb-3">
                                <legend class="h6 float-none w-auto">{{ __('cms.regions.'.$region) }}</legend>
                                @include('admin.cms.appearance', ['name' => "appearance[$region]", 'values' => old('appearance.'.$region, $content['appearance'][$region] ?? [])])
                                @include('admin.cms.image-picker', ['name' => "appearance[$region][background_image]", 'selected' => old('appearance.'.$region.'.background_image', $content['appearance'][$region]['background_image'] ?? null), 'label' => __('cms.background_image')])
                            </fieldset>
                        @endforeach
                    </details>
                    <details class="border-bottom pb-3 mb-3">
                        <summary class="h5">{{ __('site-layout.labels') }}</summary>
                        <label class="d-block my-3">
                            <span class="form-label">{{ __('site-layout.logo') }}</span>
                            <select name="logo" class="form-select">
                                <option value="">{{ __('cms.default') }}</option>
                                @foreach ($assets as $asset)
                                    <option value="{{ $asset->id }}" @selected(old('logo', $content['logo'] ?? null) === $asset->id)>{{ $asset->label }}</option>
                                @endforeach
                            </select>
                        </label>
                        @foreach (config('site-layout.labels') as $key => $translation)
                            <fieldset class="mb-3">
                                <legend class="h6">{{ __($translation) }}</legend>
                                <div class="row g-2">
                                    @foreach (['bn' => 'বাংলা', 'en' => 'English'] as $code => $language)
                                        <label class="col-sm-6">
                                            <span class="form-label small">{{ $language }}</span>
                                            <input class="form-control" name="labels[{{ $key }}][{{ $code }}]" maxlength="120"
                                                   placeholder="{{ __($translation, [], $code) }}"
                                                   value="{{ old('labels.'.$key.'.'.$code, $content['labels'][$key][$code] ?? '') }}">
                                        </label>
                                    @endforeach
                                </div>
                            </fieldset>
                        @endforeach
                    </details>
                    @foreach (config('site-layout.menus') as $group => $defaults)
                        <details class="border-bottom pb-3 mb-3" @if($group === 'main') open @endif>
                            <summary class="h5">{{ __('site-layout.'.$group) }}</summary>
                            <div data-layout-menu>
                                @foreach (\App\Services\SiteLayout::menu(['menus' => old('menus', $content['menus'] ?? [])], $group) as $index => $item)
                                    @php($name = "menus[$group][$index]")
                                    <fieldset data-layout-row class="border rounded-3 p-3 mt-3">
                                        <legend class="h6">{{ __($item['translation']) }}</legend>
                                        <input type="hidden" name="{{ $name }}[key]" value="{{ $item['key'] }}">
                                        <div class="row g-2 mb-3">
                                            @foreach (['bn' => 'বাংলা', 'en' => 'English'] as $code => $language)
                                                <label class="col-sm-6">
                                                    <span class="form-label small">{{ $language }}</span>
                                                    <input class="form-control" name="{{ $name }}[labels][{{ $code }}]" maxlength="80"
                                                           placeholder="{{ __($item['translation'], [], $code) }}"
                                                           value="{{ $item['labels'][$code] ?? '' }}">
                                                </label>
                                            @endforeach
                                        </div>
                                        <div class="d-flex flex-wrap gap-2">
                                            @include('admin.cms.visibility', ['name' => $name.'[hidden]', 'hidden' => $item['hidden']])
                                            <button class="btn btn-outline-secondary btn-sm" type="button" data-layout-move="up">{{ __('cms.up') }}</button>
                                            <button class="btn btn-outline-secondary btn-sm" type="button" data-layout-move="down">{{ __('cms.down') }}</button>
                                        </div>
                                    </fieldset>
                                @endforeach
                            </div>
                        </details>
                    @endforeach
                    <button class="btn btn-primary" type="submit">{{ __('cms.publish') }}</button>
                </div>
            </form>
            @include('admin.cms.live-preview', ['previewUrls' => [
                'bn' => route('admin.layout.preview', 'bn'),
                'en' => route('admin.layout.preview', 'en'),
            ]])
        </div>
        <script src="{{ asset('admin-panel/visibility.js') }}" defer></script>
        <script src="{{ asset('admin-panel/site-layout.js') }}" defer></script>
        <script src="{{ asset('admin-panel/live-preview.js') }}" defer></script>
    @endif
</div>
@endsection
