@extends('admin.layout')
@section('title', __('seo.pages'))
@section('content')
<div class="container-lg py-4 py-md-5">
    <a href="{{ route('admin.seo.index') }}">← {{ __('seo.pages') }}</a>
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 my-3">
        <h1 class="h2 mb-0" lang="{{ $seo->locale }}">{{ __('nav.'.$seo->page, [], $seo->locale) }}</h1>
        <div class="btn-group">
            @foreach (['bn' => 'বাংলা', 'en' => 'English'] as $code => $label)
                <a class="btn {{ $seo->locale === $code ? 'btn-primary' : 'btn-outline-secondary' }}"
                   lang="{{ $code }}" href="{{ route('admin.seo.edit', [$seo->page, $code]) }}">{{ $label }}</a>
            @endforeach
        </div>
    </div>
    @if (session('success'))
        <div role="status" class="alert alert-success">{{ session('success') }}</div>
    @endif
    <a href="{{ route($seo->page, ['locale' => $seo->locale]) }}" target="_blank" rel="noopener" class="text-break">
        {{ route($seo->page, ['locale' => $seo->locale]) }} ↗
    </a>
    <p class="text-body-secondary mt-3">{{ __('seo.fallback') }}</p>
    <form id="page-seo" enctype="multipart/form-data" action="{{ route('admin.seo.update', [$seo->page, $seo->locale]) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
            <button type="button" class="btn btn-outline-primary" data-seo-autofill><i class="bi bi-magic me-1" aria-hidden="true"></i>{{ __('seo.autofill') }}</button>
            <span class="small text-body-secondary">{{ __('seo.autofill_hint') }}</span>
            <span class="visually-hidden" role="status" data-seo-autofill-status data-complete="{{ __('seo.autofill_done') }}"></span>
        </div>
        <div class="row g-3">
            @foreach (['search' => ['title','description'], 'social' => ['og_title','og_description','twitter_title','twitter_description']] as $section => $fields)
                <div class="col-lg-6">
                    <fieldset class="bg-white border rounded-3 p-3 p-md-4 h-100">
                        <legend class="fs-5 fw-semibold">{{ __('seo.'.$section) }}</legend>
                        @foreach ($fields as $field)
                            <div class="mb-3">
                                <label for="{{ $field }}" class="form-label">{{ __('seo.'.$field) }}</label>
                                @if (str_ends_with($field, 'title'))
                                    <input class="form-control" id="{{ $field }}" name="{{ $field }}" maxlength="255"
                                           lang="{{ $seo->locale }}" value="{{ old($field, $seo->$field) }}"
                                           placeholder="{{ $field === 'title' ? $seo->defaultTitle() : '' }}" @error($field) aria-invalid="true" aria-describedby="{{ $field }}-error" @enderror>
                                @else
                                    <textarea class="form-control" rows="3" id="{{ $field }}" name="{{ $field }}" maxlength="500"
                                              lang="{{ $seo->locale }}" @error($field) aria-invalid="true" aria-describedby="{{ $field }}-error" @enderror
                                              placeholder="{{ $field === 'description' ? $seo->defaultDescription() : '' }}">{{ old($field, $seo->$field) }}</textarea>
                                @endif
                                @error($field)<div class="text-danger" id="{{ $field }}-error">{{ $message }}</div>@enderror
                            </div>
                        @endforeach
                        @if ($section === 'search')
                            <label class="form-label" for="indexable">{{ __('seo.indexable') }}</label>
                            <select class="form-select mb-3" name="indexable" id="indexable" @error('indexable') aria-invalid="true" aria-describedby="index-error" @enderror>
                                <option value="1" @selected(old('indexable', $seo->indexable))>{{ __('seo.allow') }}</option>
                                <option value="0" @selected(!old('indexable', $seo->indexable))>{{ __('seo.block') }}</option>
                            </select>
                            @error('indexable')<div class="text-danger" id="index-error">{{ $message }}</div>@enderror
                            @if ($seo->page !== 'home')
                                <label class="form-label" for="slug">{{ __('seo.slug') }}</label>
                                <input class="form-control" id="slug" name="slug" value="{{ old('slug', $seo->slug) }}" maxlength="150" aria-describedby="slug-help @error('slug') slug-error @enderror" >
                                @error('slug')<div class="text-danger" id="slug-error">{{ $message }}</div>@enderror
                                <p class="form-text" id="slug-help">{{ __('seo.alias_help') }}</p>
                                @if ($seo->slug)
                                    <a href="{{ route('page.alias', [$seo->locale, $seo->slug]) }}" target="_blank" rel="noopener">{{ __('seo.alias') }} ↗</a>
                                @endif
                            @endif
                        @endif
                    </fieldset>
                </div>
            @endforeach
        </div>
        @include('admin.seo.previews')
        <button class="btn btn-primary px-4 py-2 mt-3">{{ __('seo.save') }}</button>
    </form>
</div>
@endsection
