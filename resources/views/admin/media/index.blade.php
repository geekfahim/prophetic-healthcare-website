@extends('admin.layout')
@section('title', __('admin.media'))
@section('content')
<div class="container-xl py-4 py-md-5">
    <h1 class="mb-4">{{ __('admin.media') }}</h1>
    @if ($audioAvailable)
        <nav class="nav nav-pills gap-1 mb-3" aria-label="{{ __('admin.media') }}">
            <a @class(['nav-link', 'active' => ! $audio]) href="{{ route('admin.media.index') }}">{{ __('media.image') }}</a>
            <a @class(['nav-link', 'active' => $audio]) href="{{ route('admin.media.index', ['kind' => 'audio']) }}">{{ __('welcome-audio.audio') }}</a>
        </nav>
    @endif
    @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif
    @if ($assets === null)
        <div class="alert alert-warning" role="alert">{{ __('media.pending') }}</div>
    @elseif ($audio)
        <form method="post" action="{{ route('admin.media.audio.store') }}" enctype="multipart/form-data" class="bg-white border rounded-3 p-3 mb-3">
            @csrf
            <div class="row g-3 align-items-end">
                <label class="col-md-4">
                    <span class="form-label">{{ __('ruqyah_audio.recording') }}</span>
                    <input name="label" class="form-control" maxlength="160" value="{{ old('label') }}" required>
                </label>
                <label class="col-md-5">
                    <span class="form-label">{{ __('ruqyah_audio.upload_hint') }}</span>
                    <input name="audio" class="form-control" type="file" accept=".mp3,.wav" required>
                </label>
                <div class="col-md-3"><button class="btn btn-primary">{{ __('media.upload') }}</button></div>
            </div>
            @foreach ($errors->all() as $error)<div class="text-danger mt-2" role="alert">{{ $error }}</div>@endforeach
        </form>
        <a class="btn btn-outline-primary mb-3" href="{{ route('admin.ruqyah-audio.edit') }}">{{ __('nav.ruqyah-audio') }}</a>
        <a class="btn btn-outline-primary mb-3" href="{{ route('admin.welcome-audio.edit') }}">{{ __('welcome-audio.title') }}</a>
        <div class="list-group mb-3">
            @forelse ($assets as $asset)
                <div class="list-group-item">
                    <p class="fw-semibold mb-2">{{ $asset->label }}</p>
                    <audio controls preload="none" src="{{ route('media.audio', $asset) }}" aria-label="{{ $asset->label }}"></audio>
                </div>
            @empty
                <p class="text-body-secondary">{{ __('media.empty') }}</p>
            @endforelse
        </div>
        {{ $assets->links('pagination::bootstrap-5') }}
    @else
        <div class="row g-4">
            <div class="col-lg-4">
                <form method="post" action="{{ route('admin.media.store') }}" enctype="multipart/form-data" class="bg-white border rounded-3 p-4">
                    @csrf
                    <h2 class="h5 mb-3">{{ __('media.upload') }}</h2>
                    <div class="mb-3">
                        <label for="media-image" class="form-label">{{ __('media.image') }}</label>
                        <input id="media-image" type="file" name="image" accept="image/jpeg,image/png,image/webp" required
                               @class(['form-control', 'is-invalid' => $errors->has('image')]) aria-describedby="media-limit @error('image') media-error @enderror">
                        @error('image')<div class="invalid-feedback" id="media-error">{{ $message }}</div>@enderror
                        <div id="media-limit" class="form-text">{{ __('media.limit') }}</div>
                    </div>
                    @include('admin.media.fields', ['asset' => null])
                    <button type="submit" class="btn btn-primary">{{ __('media.upload') }}</button>
                </form>
            </div>
            <div class="col-lg-8">
                <nav class="nav nav-pills gap-1 mb-3" aria-label="{{ __('admin.media') }}">
                    <a @class(['nav-link', 'active' => ! $archived]) href="{{ route('admin.media.index') }}" @if(! $archived) aria-current="page" @endif>{{ __('media.active') }}</a>
                    <a @class(['nav-link', 'active' => $archived]) href="{{ route('admin.media.index', ['archived' => 1]) }}" @if($archived) aria-current="page" @endif>{{ __('media.archive') }}</a>
                </nav>
                <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-3 g-3">
                    @forelse ($assets as $asset)
                        <div class="col">
                            <a class="card h-100 text-decoration-none overflow-hidden" href="{{ route('admin.media.edit', $asset) }}">
                                <img class="card-img-top object-fit-cover" style="aspect-ratio: 4 / 3"
                                     src="{{ route('media.image', $asset) }}" alt="" loading="lazy">
                                <span class="card-body fw-semibold text-break">{{ $asset->label }}</span>
                            </a>
                        </div>
                    @empty
                        <p class="col-12 text-body-secondary">{{ __('media.empty') }}</p>
                    @endforelse
                </div>
                <div class="mt-4">{{ $assets->links('pagination::bootstrap-5') }}</div>
            </div>
        </div>
    @endif
</div>
@endsection
