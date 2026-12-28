@extends('admin.layout')
@section('title', __($post->exists ? 'blog.edit' : 'blog.add'))

@section('content')
<div class="container-xl py-4 py-md-5" data-blog-editor>
    <a class="d-inline-block mb-3" href="{{ route('admin.blog.index') }}"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>{{ __('admin.blog') }}</a>
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
        <h1 class="mb-0">{{ __($post->exists ? 'blog.edit' : 'blog.add') }}</h1>
        @if ($post->exists)
            <div class="d-flex flex-wrap gap-2">
                @foreach (['bn' => 'বাংলা', 'en' => 'English'] as $code => $label)
                    <a class="btn btn-outline-primary btn-sm" href="{{ route('admin.blog.preview', ['post' => $post, 'language' => $code]) }}" target="_blank" rel="noopener">{{ __('cms.preview') }} · {{ $label }}</a>
                @endforeach
            </div>
        @endif
    </div>
    @if (session('status'))<p class="alert alert-success" role="status">{{ session('status') }}</p>@endif
    @if ($errors->any())
        <div class="alert alert-danger" role="alert"><ul class="mb-0">
            @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul></div>
    @endif

    <form method="post" id="blog-post-form" enctype="multipart/form-data" action="{{ $post->exists ? route('admin.blog.update', $post) : route('admin.blog.store') }}">
        @csrf
        @if ($post->exists) @method('PUT') @endif
        <input type="hidden" name="revision" value="{{ old('revision', $post->revision ?? 0) }}">
        <div class="row g-4 align-items-start">
            <div class="col-lg-8">
                @foreach (['bn' => 'বাংলা', 'en' => 'English'] as $code => $label)
                    <details class="bg-white border rounded-3 p-3 p-md-4 mb-3" @if($code === 'bn' || $errors->any()) open @endif>
                        <summary class="h5 mb-0" lang="{{ $code }}">{{ $label }}</summary>
                        <div class="mt-3">
                            <label for="blog-title-{{ $code }}" class="form-label">{{ __('blog.title') }}</label>
                            <input lang="{{ $code }}" class="form-control mb-3" id="blog-title-{{ $code }}" name="title[{{ $code }}]" maxlength="160" value="{{ old('title.'.$code, $post->draft['title'][$code] ?? '') }}" @required($code === 'bn')>
                            <label for="blog-excerpt-{{ $code }}" class="form-label">{{ __('blog.excerpt') }}</label>
                            <textarea lang="{{ $code }}" class="form-control mb-3" id="blog-excerpt-{{ $code }}" name="excerpt[{{ $code }}]" rows="2" maxlength="350">{{ old('excerpt.'.$code, $post->draft['excerpt'][$code] ?? '') }}</textarea>
                            <label for="blog-body-{{ $code }}" class="form-label">{{ __('blog.body') }}</label>
                            <div class="d-flex flex-wrap gap-1 mb-2" data-blog-toolbar="blog-body-{{ $code }}">
                                @foreach (['heading' => 'type-h2', 'bold' => 'type-bold', 'italic' => 'type-italic', 'list' => 'list-ul', 'link' => 'link-45deg'] as $format => $icon)
                                    <button type="button" class="btn btn-sm btn-outline-secondary" data-format="{{ $format }}" title="{{ __('blog.format_'.$format) }}" aria-label="{{ __('blog.format_'.$format) }}"><i class="bi bi-{{ $icon }}" aria-hidden="true"></i></button>
                                @endforeach
                            </div>
                            <textarea lang="{{ $code }}" class="form-control" id="blog-body-{{ $code }}" name="body[{{ $code }}]" rows="12" maxlength="40000" aria-describedby="blog-body-hint-{{ $code }}">{{ old('body.'.$code, $post->draft['body'][$code] ?? '') }}</textarea>
                            <p class="form-text mb-0" id="blog-body-hint-{{ $code }}">{{ __('blog.editor_hint') }}</p>
                        </div>
                    </details>
                @endforeach
                <details class="bg-white border rounded-3 p-3 p-md-4 mb-3">
                    <summary class="h5 mb-0">{{ __('blog.seo') }}</summary>
                    <p class="text-body-secondary mt-2">{{ __('seo.blog_fallback') }}</p>
                    @foreach (['bn' => 'বাংলা', 'en' => 'English'] as $code => $label)
                        <fieldset class="border-top pt-3 mb-3">
                            <legend class="fs-6">{{ $label }}</legend>
                            @foreach (\App\Models\BlogPost::SEARCH_FIELDS as $field => $limit)
                                @php
                                    $fieldLabel = str_starts_with($field, 'seo_') ? 'blog.'.$field : 'seo.'.$field;
                                    $value = old($field.'.'.$code, $post->draft[$field][$code] ?? '');
                                @endphp
                                <label class="d-block mb-2">
                                    <span class="form-label">{{ __($fieldLabel) }}</span>
                                    @if (str_ends_with($field, '_title'))
                                        <input class="form-control" lang="{{ $code }}" name="{{ $field }}[{{ $code }}]" maxlength="{{ $limit }}" value="{{ $value }}">
                                    @else
                                        <textarea class="form-control" lang="{{ $code }}" name="{{ $field }}[{{ $code }}]" maxlength="{{ $limit }}" rows="2">{{ $value }}</textarea>
                                    @endif
                                </label>
                            @endforeach
                        </fieldset>
                    @endforeach
                    <input type="hidden" name="indexable" value="0">
                    <label class="form-check form-switch mt-3">
                        <input type="checkbox" name="indexable" value="1" class="form-check-input" @checked(old('indexable', $post->draft['indexable'] ?? true))> {{ __('blog.indexable') }}
                    </label>
                </details>
            </div>

            <div class="col-lg-4">
                <section class="bg-white border rounded-3 p-3 mb-3" aria-label="{{ __('blog.publish') }}">
                    <div class="d-flex justify-content-between gap-2 mb-3">
                        <h2 class="h5 mb-0">{{ __('blog.publish') }}</h2>
                        <span @class(['badge', 'text-bg-success' => $post->published_at, 'text-bg-secondary' => ! $post->published_at])>{{ __($post->published_at ? 'blog.published' : 'blog.draft') }}</span>
                    </div>
                    <label class="d-block mb-3">
                        <span class="form-label">{{ __('cms.slug') }}</span>
                        <input class="form-control" name="slug" dir="ltr" pattern="[a-z0-9]+(-[a-z0-9]+)*" maxlength="150" value="{{ $post->published !== null ? $post->slug : old('slug', $post->slug) }}" @readonly($post->published !== null) required>
                        <span class="form-text">{{ __($post->published === null ? 'blog.slug_hint' : 'blog.slug_locked') }}</span>
                    </label>
                    <div class="d-flex flex-wrap gap-2">
                        <button class="btn btn-outline-primary" name="action" value="draft">{{ __('cms.save_draft') }}</button>
                        <button class="btn btn-primary" name="action" value="publish">{{ __('cms.publish') }}</button>
                        @if ($post->published_at)<button class="btn btn-link" form="blog-unpublish">{{ __('blog.unpublish') }}</button>@endif
                    </div>
                    @if ($post->published_at)<a class="d-inline-block mt-3" href="{{ route('blog.post', ['locale' => app()->getLocale(), 'slug' => $post->slug]) }}" target="_blank" rel="noopener">{{ __('blog.view_live') }} ↗</a>@endif
                </section>
                <section class="bg-white border rounded-3 p-3 mb-3" aria-label="{{ __('blog.featured_image') }}">
                    <h2 class="h5">{{ __('blog.featured_image') }}</h2>
                    @include('admin.blog.image-field', ['image' => \App\Models\BlogPost::image($post->draft, $defaultImage, app()->getLocale()), 'canRemove' => ! empty($post->draft['image_id'])])
                    @foreach (['bn' => 'বাংলা', 'en' => 'English'] as $code => $label)
                        <label class="d-block mt-2">
                            <span class="form-label">{{ __('blog.image_alt') }} · {{ $label }}</span>
                            <input class="form-control" lang="{{ $code }}" name="image_alt[{{ $code }}]" maxlength="160" value="{{ old('image_alt.'.$code, $post->draft['image_alt'][$code] ?? '') }}">
                        </label>
                    @endforeach
                </section>
                <section class="bg-white border rounded-3 p-3 mb-3" aria-label="{{ __('blog.article_info') }}">
                    <h2 class="h5">{{ __('blog.article_info') }}</h2>
                    @foreach (['bn' => 'বাংলা', 'en' => 'English'] as $code => $label)
                        <label class="d-block mb-2">
                            <span class="form-label">{{ __('blog.category') }} · {{ $label }}</span>
                            <input class="form-control" lang="{{ $code }}" name="category[{{ $code }}]" maxlength="80" value="{{ old('category.'.$code, $post->draft['category'][$code] ?? '') }}">
                        </label>
                    @endforeach
                    <label class="d-block">
                        <span class="form-label">{{ __('blog.source_url') }}</span>
                        <input class="form-control" name="source_url" dir="ltr" type="url" maxlength="2048" value="{{ old('source_url', $post->draft['source_url'] ?? '') }}">
                    </label>
                </section>
            </div>
        </div>
    </form>
    @if ($post->published_at)
        <form method="post" id="blog-unpublish" action="{{ route('admin.blog.unpublish', $post) }}">
            @csrf
            <input type="hidden" name="revision" value="{{ $post->revision }}">
        </form>
    @endif
</div>
<script defer src="{{ asset('admin-panel/blog.js') }}?v={{ filemtime(public_path('admin-panel/blog.js')) }}"></script>
@endsection
