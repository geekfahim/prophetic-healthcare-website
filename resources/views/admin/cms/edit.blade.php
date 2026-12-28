@extends('admin.layout')
@section('title', __('admin.pages'))
@section('content')
@php
    $draft = $page->draft ?? [];
    $shownFields = [];
@endphp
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
            <fieldset class="border rounded-3 p-3 mb-4">
                <legend class="h6 float-none w-auto">{{ __('admin.seo') }}</legend>
                <input type="hidden" name="search_indexable" value="0">
                <label class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="search_indexable" value="1" @checked(old('search_indexable', $draft['search_indexable'] ?? false))>
                    <span class="form-check-label">{{ __('seo.allow_indexing') }}</span>
                </label>
                @foreach (['bn' => 'বাংলা', 'en' => 'English'] as $code => $language)
                    <label class="d-block mb-2">
                        <span class="form-label">{{ __('seo.description') }} · {{ $language }}</span>
                        <textarea name="search_description[{{ $code }}]" class="form-control" rows="2" maxlength="500">{{ old('search_description.'.$code, $draft['search_description'][$code] ?? '') }}</textarea>
                    </label>
                @endforeach
            </fieldset>
        @endif
        <h2 class="h5">{{ __('cms.existing_sections') }}</h2>
        <p class="text-body-secondary">{{ __('cms.copy_hint') }}</p>
        <p class="text-body-secondary">{{ __('cms.color_hint') }}</p>
        <p><a href="{{ route('admin.media.index') }}" target="_blank" rel="noopener">{{ __('cms.media_upload') }} ↗</a></p>
        @foreach ($regions as $region => $definition)
            <details class="border rounded-3 mb-3 p-3">
                <summary class="h6 mb-0">{{ __('cms.regions.'.$region) }}</summary>
                <div class="pt-3">
                    @include('admin.cms.appearance', ['name' => "regions[$region]", 'values' => old('regions.'.$region, $draft['regions'][$region] ?? [])])
                    @include('admin.cms.image-picker', ['name' => "regions[$region][background_image]", 'selected' => old('regions.'.$region.'.background_image', $draft['regions'][$region]['background_image'] ?? null), 'label' => __('cms.background_image')])
                    @if ($region === 'hero')
                        @include('admin.cms.image-picker', ['name' => 'hero_image', 'selected' => old('hero_image', $draft['hero_image'] ?? null), 'label' => __('cms.hero_image')])
                    @endif
                    @foreach ($definition['images'] ?? [] as $image => $label)
                        @include('admin.cms.image-picker', ['name' => "regions[$region][images][$image]", 'selected' => old("regions.$region.images.$image", $draft['regions'][$region]['images'][$image] ?? null), 'label' => __($label)])
                    @endforeach
                    @foreach (array_diff(array_unique($definition['copy'] ?? []), $shownFields) as $key)
                        @php
                            $fieldIndex = array_search($key, $fields, true);
                            $shownFields[] = $key;
                        @endphp
                        <fieldset class="mt-3 border-top pt-2">
                            <legend class="fs-6 float-none mb-1">{{ \Illuminate\Support\Str::limit(\App\Services\CmsContent::defaultText($key, app()->getLocale()), 100) }}</legend>
                            <div class="row g-2">
                                @foreach (['bn' => 'বাংলা', 'en' => 'English'] as $code => $language)
                                    <label class="col-md-6">
                                        <span class="form-label small">{{ $language }}</span>
                                        <textarea name="copy[{{ $code }}][{{ $fieldIndex }}]" class="form-control" rows="2" maxlength="4000" placeholder="{{ \App\Services\CmsContent::defaultText($key, $code) }}">{{ old('copy.'.$code.'.'.$fieldIndex, $draft['copy'][$code][$key] ?? '') }}</textarea>
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>
                    @endforeach
                </div>
            </details>
        @endforeach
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
