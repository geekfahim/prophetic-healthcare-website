@extends('admin.layout')
@section('title', __('admin.blog'))

@section('content')
<div class="container-xl py-4 py-md-5">
    <div class="d-flex flex-wrap gap-3 justify-content-between align-items-center mb-4">
        <h1 class="mb-0">{{ __('admin.blog') }}</h1>
        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-outline-primary" href="{{ route('admin.blog.settings') }}"><i class="bi bi-image me-1" aria-hidden="true"></i>{{ __('blog.default_image') }}</a>
            @if ($posts !== null)
                <a class="btn btn-primary" href="{{ route('admin.blog.create') }}"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>{{ __('blog.add') }}</a>
            @endif
        </div>
    </div>
    @if ($posts === null)
        <p class="alert alert-warning" role="status">{{ __('cms.pending') }}</p>
    @else
        <form class="row g-2 align-items-end mb-3" method="get" action="{{ route('admin.blog.index') }}">
            <label class="col-sm-5 col-md-4">
                <span class="form-label">{{ __('blog.search') }}</span>
                <input class="form-control" type="search" name="q" value="{{ $search }}" maxlength="120">
            </label>
            <label class="col-sm-4 col-md-3">
                <span class="form-label">{{ __('blog.status') }}</span>
                <select class="form-select" name="status">
                    <option value="">{{ __('blog.all') }}</option>
                    <option value="published" @selected($status === 'published')>{{ __('blog.published') }}</option>
                    <option value="draft" @selected($status === 'draft')>{{ __('blog.draft') }}</option>
                </select>
            </label>
            <div class="col-auto"><button class="btn btn-outline-primary">{{ __('blog.search_button') }}</button></div>
        </form>

        <div class="list-group mb-3">
            @forelse ($posts as $post)
                @php
                    $language = app()->getLocale();
                    $title = \App\Models\BlogPost::text($post->draft, 'title', $language);
                    $image = \App\Models\BlogPost::image($post->draft, \App\Models\WebsiteSetting::current()['blog']['image_id'], $language);
                @endphp
                <div class="list-group-item d-flex align-items-center flex-wrap gap-3 py-3">
                    <img src="{{ $image['url'] }}" width="68" height="54" class="rounded object-fit-cover flex-shrink-0" alt="" loading="lazy">
                    <div class="flex-grow-1 text-break">
                        <a class="fw-semibold d-inline-block" href="{{ route('admin.blog.edit', $post) }}">{{ $title }}</a>
                        <div class="small text-body-secondary">{{ \App\Models\BlogPost::text($post->draft, 'category', $language) }}
                            @if ($post->published_at) · <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->locale($language)->isoFormat('LL') }}</time>@endif
                        </div>
                    </div>
                    <span @class(['badge', 'text-bg-success' => $post->published_at, 'text-bg-secondary' => ! $post->published_at])>{{ __($post->published_at ? 'blog.published' : 'blog.draft') }}</span>
                    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.blog.edit', $post) }}" aria-label="{{ __('blog.edit') }} · {{ $title }}"><i class="bi bi-pencil" aria-hidden="true"></i></a>
                </div>
            @empty
                <p class="list-group-item mb-0">{{ __('blog.empty') }}</p>
            @endforelse
        </div>
        {{ $posts->links('pagination::bootstrap-5') }}
    @endif
</div>
@endsection
