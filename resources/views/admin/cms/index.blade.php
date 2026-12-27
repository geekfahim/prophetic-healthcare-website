@extends('admin.layout')
@section('title', __('admin.pages'))
@section('content')
<div class="container-xl py-4 py-md-5">
    <h1>{{ __('admin.pages') }}</h1>
    @if (! $ready)
        <p class="alert alert-warning">{{ __('cms.pending') }}</p>
    @else
        <div class="row g-4 mt-2">
            <div class="col-lg-8">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                    <h2 class="h5 mb-0">{{ __('cms.existing') }}</h2>
                    <a href="{{ route('admin.layout.edit') }}">{{ __('site-layout.title') }}</a>
                </div>
                <div class="list-group mb-4">
                    @foreach ($builtIns as $key => $path)
                        <a class="list-group-item list-group-item-action d-flex justify-content-between" href="{{ route('admin.cms.edit', $key) }}">
                            <span>{{ __('nav.'.$key) }}</span><code>/{{ trim($path, '/') }}</code>
                        </a>
                    @endforeach
                </div>
                <h2 class="h5">{{ __('cms.custom') }}</h2>
                <div class="list-group mb-3">
                    @forelse ($custom as $page)
                        <a class="list-group-item list-group-item-action d-flex justify-content-between" href="{{ route('admin.cms.edit', $page->key) }}">
                            <span>{{ $page->draft['title']['bn'] ?? $page->key }}</span>
                            <code>/p/{{ $page->key }}</code>
                        </a>
                    @empty
                        <p class="text-body-secondary">{{ __('cms.empty') }}</p>
                    @endforelse
                </div>
                {{ $custom->links('pagination::bootstrap-5') }}
            </div>
            <div class="col-lg-4">
                <form class="bg-white border rounded-3 p-4" method="post" action="{{ route('admin.cms.store') }}">
                    @csrf
                    <h2 class="h5">{{ __('cms.create') }}</h2>
                    <label for="title" class="form-label">{{ __('cms.title') }} · বাংলা</label>
                    <input name="title" id="title" class="form-control mb-2" value="{{ old('title') }}" maxlength="160" required>
                    @error('title')<div class="text-danger mb-2">{{ $message }}</div>@enderror
                    <label for="key" class="form-label">{{ __('cms.slug') }}</label>
                    <input name="key" id="key" class="form-control mb-2" value="{{ old('key') }}" maxlength="150" pattern="[a-z0-9]+(-[a-z0-9]+)*" required>
                    @error('key')<div class="text-danger mb-2">{{ $message }}</div>@enderror
                    <button class="btn btn-primary mt-2">{{ __('cms.create') }}</button>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection
