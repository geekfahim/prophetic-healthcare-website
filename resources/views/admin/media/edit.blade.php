@extends('admin.layout')
@section('title', __('media.edit'))
@section('content')
<div class="container-xl py-4 py-md-5">
    <a class="d-inline-block mb-3" href="{{ route('admin.media.index', ['archived' => (int) (bool) $asset->archived_at]) }}">← {{ __('admin.media') }}</a>
    <h1 class="mb-4">{{ __('media.edit') }}</h1>
    <div class="row g-4">
        <div class="col-md-6">
            <img class="img-fluid rounded border" src="{{ route('media.image', $asset) }}"
                 alt="{{ $asset->{'alt_'.app()->getLocale()} ?? '' }}">
            <div class="mt-3">
                <label for="media-url" class="form-label">{{ __('media.url') }}</label>
                <input class="form-control" id="media-url" type="url" readonly value="{{ route('media.image', $asset) }}">
            </div>
        </div>
        <div class="col-md-6">
            <form action="{{ route('admin.media.update', $asset) }}" method="post" class="bg-white border rounded-3 p-4">
                @csrf
                @method('PUT')
                @include('admin.media.fields')
                <div class="mb-4">
                    <label for="archived" class="form-label">{{ __('media.visibility') }}</label>
                    <select id="archived" name="archived" class="form-select" aria-describedby="archive-hint">
                        <option value="0" @selected((string) old('archived', (int) (bool) $asset->archived_at) === '0')>{{ __('media.active') }}</option>
                        <option value="1" @selected((string) old('archived', (int) (bool) $asset->archived_at) === '1')>{{ __('media.archive') }}</option>
                    </select>
                    <div id="archive-hint" class="form-text">{{ __('media.archive_hint') }}</div>
                </div>
                <button type="submit" class="btn btn-primary">{{ __('settings.save') }}</button>
            </form>
        </div>
    </div>
</div>
@endsection
