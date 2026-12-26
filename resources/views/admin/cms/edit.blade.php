@extends('admin.layout')
@section('title', __('admin.pages'))
@section('content')
@php($draft = $page->draft ?? [])
<div class="container-xl py-4 py-md-5">
    <a href="{{ route('admin.cms.index') }}">← {{ __('admin.pages') }}</a>
    <h1 class="mt-2">{{ $page->built_in ? __('nav.'.$page->key) : ($draft['title']['bn'] ?? $page->key) }}</h1>
    <div class="d-flex gap-3 mb-4">
        @foreach (['bn'=>'বাংলা', 'en'=>'English'] as $code => $language)
            <a href="{{ route('admin.cms.preview', [$page->key, $code]) }}" target="_blank" rel="noopener">{{ __('cms.preview') }} · {{ $language }}</a>
        @endforeach
    </div>
    @if (session('status'))<div role="status" class="alert alert-success">{{ session('status') }}</div>@endif
    @if ($errors->any())
        <div role="alert" class="alert alert-danger">
            <ul class="mb-0">@foreach ($errors->all() as $message)<li>{{ $message }}</li>@endforeach</ul>
        </div>
    @endif
    <div class="row g-4 align-items-start">
    <form id="cms-editor" action="{{ route('admin.cms.update', $page->key) }}" method="post" class="col-xl-6">
      <div class="bg-white border rounded-3 p-3 p-md-4">
        @csrf
        @method('PUT')
        <input type="hidden" name="revision" value="{{ old('revision', $page->revision ?? 0) }}">
        @if (! $page->built_in)
            <div class="row g-3 mb-4">
                @foreach (['bn' => 'বাংলা', 'en' => 'English'] as $code => $language)
                    <label class="col-md-6">
                        <span class="form-label">{{ __('cms.title') }} · {{ $language }}</span>
                        <input name="title[{{ $code }}]" value="{{ old('title.'.$code, $draft['title'][$code] ?? '') }}" class="form-control" maxlength="160" @required($code === 'bn')>
                    </label>
                @endforeach
            </div>
        @endif
        @if ($page->key !== 'survey')
            <label class="d-block mb-4">
                <span class="form-label">{{ __('cms.hero_image') }}</span>
                <select name="hero_image" class="form-select">
                    <option value="">{{ __('cms.default') }}</option>
                    @foreach ($assets as $asset)
                        <option value="{{ $asset->id }}" @selected(old('hero_image', $draft['hero_image'] ?? null) === $asset->id)>{{ $asset->label }}</option>
                    @endforeach
                </select>
            </label>
        @endif
        @if ($fields)
            <details class="mb-4">
                <summary class="h5">{{ __('cms.copy') }}</summary>
                <p class="text-body-secondary">{{ __('cms.copy_hint') }}</p>
                @foreach ($fields as $fieldIndex => $key)
                    <fieldset class="mb-3 border-bottom pb-3">
                        <legend class="fs-6">{{ __($key, [], app()->getLocale()) }}</legend>
                        <div class="row g-3">
                            @foreach (['bn' => 'বাংলা', 'en' => 'English'] as $code => $language)
                                <label class="col-md-6">
                                    <span class="form-label">{{ $language }}</span>
                                    <textarea name="copy[{{ $code }}][{{ $fieldIndex }}]" class="form-control" rows="2" maxlength="4000" placeholder="{{ __($key, [], $code) }}">{{ old('copy.'.$code.'.'.$fieldIndex, $draft['copy'][$code][$key] ?? '') }}</textarea>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>
                @endforeach
            </details>
        @endif
        @if ($page->key === 'home')
            <h2 class="h5">{{ __('cms.home_sections') }}</h2>
            <div id="cms-home-sections" class="mb-4">
                @foreach (old('home_sections', \App\Services\CmsContent::homeSections($draft)) as $index => $item)
                    <div class="d-flex flex-wrap align-items-center gap-2 border rounded p-2 mb-2" data-home-section>
                        <strong class="me-auto">{{ __(config('cms.home_sections.'.$item['key'], 'cms.section')) }}</strong>
                        <input name="home_sections[{{ $index }}][key]" type="hidden" value="{{ $item['key'] }}">
                        @include('admin.cms.visibility', ['name' => "home_sections[$index][hidden]", 'hidden' => $item['hidden']])
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-home-move="up">{{ __('cms.up') }}</button>
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-home-move="down">{{ __('cms.down') }}</button>
                    </div>
                @endforeach
            </div>
        @endif
        <h2 class="h5">{{ __('cms.sections') }}</h2>
        <div id="cms-sections">
            @foreach (old('sections', $draft['sections'] ?? []) as $index => $section)
                @include('admin.cms.section')
            @endforeach
        </div>
        <template id="cms-section-template">@include('admin.cms.section', ['index' => '__index__', 'section' => []])</template>
        <button class="btn btn-outline-primary mb-4" type="button" id="cms-section-add">{{ __('cms.add') }}</button>
        <div class="border-top pt-3 d-flex flex-wrap gap-2">
            <button class="btn btn-outline-primary" name="action" value="draft">{{ __('cms.save_draft') }}</button>
            <button class="btn btn-primary" name="action" value="publish">{{ __('cms.publish') }}</button>
            @if ($page->published !== null)
                <button class="btn btn-outline-danger" form="cms-unpublish">{{ __('cms.unpublish') }}</button>
            @endif
        </div>
      </div>
    </form>
    @include('admin.cms.live-preview', ['previewUrls' => [
        'bn' => route('admin.cms.live-preview', [$page->key, 'bn']),
        'en' => route('admin.cms.live-preview', [$page->key, 'en']),
    ]])
    </div>
    @if ($page->published !== null)
        <form action="{{ route('admin.cms.update', $page->key) }}" method="post" id="cms-unpublish">
            @csrf
            @method('PUT')
            <input name="revision" type="hidden" value="{{ $page->revision }}">
            <input name="action" type="hidden" value="unpublish">
        </form>
    @endif
</div>
<script src="{{ asset('admin-panel/visibility.js') }}" defer></script>
<script src="{{ asset('admin-panel/cms.js') }}" defer></script>
<script src="{{ asset('admin-panel/live-preview.js') }}" defer></script>
@endsection
