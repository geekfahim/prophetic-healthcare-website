@extends('admin.layout')
@section('title', __('welcome-audio.title'))
@section('content')
<div class="container-lg py-4 py-md-5">
    <h1 class="h3 mb-3">{{ __('welcome-audio.title') }}</h1>
    @if (!$ready)
        <div class="alert alert-warning" role="alert">{{ __('welcome-audio.pending') }}</div>
    @else
        @if (session('status'))<div class="alert alert-success" role="status">{{ session('status') }}</div>@endif
        @if ($errors->any())
            <div class="alert alert-danger" role="alert"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        <form id="welcome-audio-settings" method="post" enctype="multipart/form-data" action="{{ route('admin.welcome-audio.update') }}" class="bg-white border rounded-3 p-3 p-md-4">
            @csrf
            @method('PUT')
            <div class="form-check form-switch mb-4">
                <input type="hidden" name="enabled" value="0">
                <input class="form-check-input" type="checkbox" name="enabled" value="1" id="welcome-enabled" @checked(old('enabled', $settings['enabled']))>
                <label class="form-check-label fw-semibold" for="welcome-enabled">{{ __('welcome-audio.enabled') }}</label>
            </div>
            <div class="row g-3 mb-4">
                <label class="col-md-6">
                    <span class="form-label">{{ __('welcome-audio.scope') }}</span>
                    <select class="form-select" name="scope">
                        @foreach (['home', 'all'] as $key)
                            <option value="{{ $key }}" @selected(old('scope', $settings['scope']) === $key)>{{ __('welcome-audio.scope_'.$key) }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="col-md-6">
                    <span class="form-label">{{ __('welcome-audio.frequency') }}</span>
                    <select class="form-select" name="frequency">
                        @foreach (\App\Services\WelcomeAudio::FREQUENCIES as $key)
                            <option value="{{ $key }}" @selected(old('frequency', $settings['frequency']) === $key)>{{ __('welcome-audio.frequency_'.$key) }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="col-md-6">
                    <span class="form-label">{{ __('welcome-audio.volume') }}</span>
                    <input class="form-control" type="number" name="volume" min="0" max="100" step="1" required value="{{ old('volume', $settings['volume']) }}">
                </label>
                <label class="col-md-6">
                    <span class="form-label">{{ __('welcome-audio.delay') }}</span>
                    <input class="form-control" type="number" name="delay" min="0" max="30" step="1" required value="{{ old('delay', $settings['delay']) }}">
                </label>
            </div>
            <fieldset class="border rounded-3 p-3 mb-3">
                <legend class="h6 px-1">{{ __('welcome-audio.audio') }}</legend>
                <label class="d-block mb-3">
                    <span class="form-label">{{ __('welcome-audio.source') }}</span>
                    <select class="form-select" name="source">
                        @foreach (['current', 'default', 'library', 'upload', 'remove'] as $key)
                            <option value="{{ $key }}" @disabled($key === 'library' && $assets->isEmpty()) @selected(old('source', 'current') === $key)>{{ __('welcome-audio.source_'.$key) }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="mb-3" data-audio-field="library" @if(old('source') !== 'library') hidden @endif>
                    <span class="form-label">{{ __('admin.media') }}</span>
                    <select class="form-select" name="media_id">
                        @foreach ($assets as $asset)
                            <option value="{{ $asset->id }}" data-url="{{ route('media.audio', $asset) }}" @selected(old('media_id', $settings['media_id']) === $asset->id)>{{ $asset->label }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="mb-3" data-audio-field="upload" @if(old('source') !== 'upload') hidden @endif>
                    <span class="form-label">{{ __('welcome-audio.upload') }}</span>
                    <input class="form-control" name="audio" type="file" accept=".mp3,.wav,audio/mpeg,audio/wav">
                    <span class="form-text">{{ __('welcome-audio.file_hint') }}</span>
                </label>
                <p class="small text-body-secondary">{{ __('welcome-audio.source_hint') }}</p>
                <audio data-audio-preview controls preload="none" aria-label="{{ __('welcome-audio.preview') }}" class="mw-100"
                       data-current="{{ $preview }}" data-default="{{ asset('frontend/audio/assalamu-alaikum.wav') }}"
                       @if ($preview) src="{{ $preview }}" @else hidden @endif></audio>
            </fieldset>
            <button class="btn btn-primary" type="submit"><i class="bi bi-check-lg me-1" aria-hidden="true"></i>{{ __('settings.save') }}</button>
        </form>
        <script defer src="{{ asset('admin-panel/welcome-audio.js') }}"></script>
    @endif
</div>
@endsection
