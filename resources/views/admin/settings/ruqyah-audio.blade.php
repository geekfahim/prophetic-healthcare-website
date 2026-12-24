@extends('admin.layout')
@section('title', __('nav.ruqyah-audio'))
@section('content')
<div class="container-xl py-4 py-md-5">
    <h1 class="mb-4">{{ __('nav.ruqyah-audio') }}</h1>
    @if (! $ready)
        <p class="alert alert-warning">{{ __('settings.pending') }}</p>
    @else
        @if (session('status'))<p class="alert alert-success" role="status">{{ session('status') }}</p>@endif
        @foreach ($errors->all() as $error)<p class="alert alert-danger" role="alert">{{ $error }}</p>@endforeach
        <form method="post" action="{{ route('admin.ruqyah-audio.update') }}" class="bg-white border rounded-3 p-3 p-md-4 mb-4">
            @csrf
            @method('PUT')
            <label for="ruqyah-playlist" class="form-label fw-semibold">{{ __('ruqyah_audio.playlist_url') }}</label>
            <div class="d-flex flex-wrap gap-2">
                <input id="ruqyah-playlist" name="playlist_url" class="form-control w-auto flex-grow-1" type="url" dir="ltr"
                       maxlength="2048" value="{{ old('playlist_url', $playlist ? \App\Services\RuqyahPlaylist::url($playlist) : '') }}" aria-describedby="ruqyah-playlist-hint">
                <button class="btn btn-primary">{{ __('ruqyah_audio.import') }}</button>
            </div>
            <div class="form-text" id="ruqyah-playlist-hint">{{ __('ruqyah_audio.import_hint') }}</div>
        </form>

        @if ($playlist)
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                <h2 class="h5 mb-0">{{ __('ruqyah_audio.recordings') }}</h2>
                <a class="btn btn-outline-primary" href="{{ route('admin.media.index', ['kind' => 'audio']) }}">{{ __('ruqyah_audio.manage_media') }}</a>
            </div>
            <p class="text-body-secondary">{{ $tracks === null ? __('ruqyah_audio.keyless_hint') : __('ruqyah_audio.recording_hint') }}</p>
            <div class="list-group">
                @foreach ($tracks ?? [] as $video => $title)
                    <form method="post" action="{{ route('admin.ruqyah-audio.recording', $video) }}" class="list-group-item py-3">
                        @csrf
                        @method('PUT')
                        <input name="playlist" type="hidden" value="{{ $playlist }}">
                        <label class="d-block fw-semibold mb-2 text-break" for="track-{{ $video }}" dir="auto">{{ $title }}</label>
                        <div class="d-flex gap-2">
                            <select id="track-{{ $video }}" name="media_id" class="form-select">
                                <option value="">{{ __('ruqyah_audio.no_recording') }}</option>
                                @foreach ($assets as $asset)
                                    <option value="{{ $asset->id }}" @selected(($recordings[$video] ?? null) === $asset->id)>{{ $asset->label }}</option>
                                @endforeach
                            </select>
                            <button class="btn btn-outline-primary">{{ __('ruqyah_audio.save') }}</button>
                        </div>
                    </form>
                @endforeach
            </div>
        @endif
    @endif
</div>
@endsection
