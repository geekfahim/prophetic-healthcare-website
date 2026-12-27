@extends('layouts.frontend')

@push('head')
    <link rel="stylesheet" href="{{ asset('frontend/css/ruqyah-audio.css') }}?v={{ filemtime(public_path('frontend/css/ruqyah-audio.css')) }}">
    <script defer src="{{ asset('frontend/js/ruqyah-audio.js') }}?v={{ filemtime(public_path('frontend/js/ruqyah-audio.js')) }}"></script>
@endpush

@section('content')
    @include('pages.page-hero', ['title' => $copy('nav.ruqyah-audio'), 'description' => $copy('meta.ruqyah-audio')])

    <section @include('pages.cms-style', ['slot' => 'library']) class="ra-library" aria-labelledby="ra-playlist-heading">
        <div class="wrap" data-ruqyah-audio data-titles-url="{{ route('ruqyah-audio.titles') }}"
             data-track-label="{{ $copy('ruqyah_audio.track_number') }}"
             data-play-label="{{ $copy('ruqyah_audio.play_title') }}" data-pause-label="{{ $copy('ruqyah_audio.pause_title') }}"
             data-play="{{ $copy('ruqyah_audio.play_control') }}" data-pause="{{ $copy('ruqyah_audio.pause_control') }}"
             data-count-label="{{ $copy('ruqyah_audio.track_count') }}" data-filtered-label="{{ $copy('ruqyah_audio.track_count_filtered') }}">
            <div class="ra-toolbar">
                <div>
                    <h2 id="ra-playlist-heading">{{ $copy('ruqyah_audio.recordings') }}</h2>
                    <p class="ra-track-count" data-track-count aria-live="polite" hidden></p>
                </div>
                @if ($ruqyahAudio['playlist'])
                    <label class="ra-search" data-track-search hidden>
                        @include('pages.ruqyah-player-icon', ['icon' => 'search'])
                        <span class="ra-sr-only">{{ $copy('ruqyah_audio.search') }}</span>
                        <input type="search" autocomplete="off" placeholder="{{ $copy('ruqyah_audio.search_hint') }}">
                    </label>
                @endif
            </div>
            @if ($ruqyahAudio['playlist'])
                <div class="ra-video-frame" data-video-frame>
                    <div class="ra-video-header">
                        <span>{{ $copy('ruqyah_audio.youtube_player') }}</span>
                        <button class="ra-icon-button" type="button" data-undock aria-label="{{ $copy('ruqyah_audio.close_video') }}" hidden>
                            @include('pages.ruqyah-player-icon', ['icon' => 'close'])
                        </button>
                    </div>
                    <iframe id="ruqyah-video-player" data-youtube-player data-playlist="{{ $ruqyahAudio['id'] }}"
                            src="https://www.youtube.com/embed?{{ http_build_query(['listType' => 'playlist', 'list' => $ruqyahAudio['id'], 'enablejsapi' => 1, 'origin' => request()->getSchemeAndHttpHost(), 'playsinline' => 1, 'hl' => $locale], '', '&', PHP_QUERY_RFC3986) }}"
                            title="{{ $copy('ruqyah_audio.youtube_player') }}" referrerpolicy="strict-origin-when-cross-origin"
                            allow="autoplay; encrypted-media; picture-in-picture; fullscreen" allowfullscreen></iframe>
                </div>

                <p class="ra-message" data-track-loading role="status" hidden>{{ $copy('ruqyah_audio.loading_tracks') }}</p>
                <p class="ra-message" data-track-unavailable role="status" hidden>{{ $copy('ruqyah_audio.use_player') }}</p>
                <p class="ra-message" data-empty-search role="status" hidden>{{ $copy('ruqyah_audio.no_results') }}</p>

                <ol class="ra-tracks" data-track-list>
                    @foreach ($ruqyahAudio['tracks'] as $track)
                        <li class="ra-track" data-track data-video="{{ $track['id'] }}">
                            <span class="ra-track-number" data-number aria-hidden="true">{{ $locale === 'bn' ? strtr((string) $loop->iteration, array_combine(range(0, 9), mb_str_split('০১২৩৪৫৬৭৮৯'))) : $loop->iteration }}</span>
                            <span class="ra-track-title" data-title dir="auto">{{ $track['title'] }}</span>
                            <a class="ra-track-action ra-toggle" href="{{ $track['audio'] ?: \App\Services\RuqyahPlaylist::watchUrl($track['id']) }}" data-track-action @if ($track['audio']) data-local-audio @endif
                               aria-label="{{ $copy('ruqyah_audio.play_title', ['title' => $track['title']]) }}">
                                <span data-play-icon>@include('pages.ruqyah-player-icon', ['icon' => 'play'])</span>
                                <span data-pause-icon>@include('pages.ruqyah-player-icon', ['icon' => 'pause'])</span>
                            </a>
                        </li>
                    @endforeach
                </ol>
                <template data-track-template>
                    <li class="ra-track" data-track>
                        <span class="ra-track-number" data-number aria-hidden="true"></span>
                        <span class="ra-track-title" data-title dir="auto"></span>
                        <a class="ra-track-action ra-toggle" data-track-action>
                            <span data-play-icon>@include('pages.ruqyah-player-icon', ['icon' => 'play'])</span>
                            <span data-pause-icon>@include('pages.ruqyah-player-icon', ['icon' => 'pause'])</span>
                        </a>
                    </li>
                </template>

                <a class="ra-source" href="{{ $ruqyahAudio['playlist'] }}" target="_blank" rel="noopener noreferrer">{{ $copy('ruqyah_audio.youtube_playlist') }} <span aria-hidden="true">↗</span></a>

                <audio preload="none" hidden></audio>
                <div class="ra-player" data-player hidden role="region" aria-label="{{ $copy('ruqyah_audio.player') }}">
                    <p class="ra-player-error" data-playback-error role="status" hidden>{{ $copy('ruqyah_audio.playback_error') }}</p>
                    <div class="ra-player-inner">
                        <div class="ra-now">
                            <span class="ra-now-icon">@include('pages.ruqyah-player-icon', ['icon' => 'headphones'])</span>
                            <div class="ra-now-copy">
                                <span class="ra-player-label">{{ $copy('ruqyah_audio.player') }}</span>
                                <p data-track-title dir="auto" aria-live="polite">{{ $copy('ruqyah_audio.choose') }}</p>
                            </div>
                        </div>
                        <div class="ra-transport">
                            <button class="ra-icon-button" type="button" data-previous aria-label="{{ $copy('ruqyah_audio.previous') }}" disabled>@include('pages.ruqyah-player-icon', ['icon' => 'previous'])</button>
                            <button class="ra-primary-button ra-toggle" type="button" data-toggle aria-label="{{ $copy('ruqyah_audio.play_control') }}" disabled>
                                <span data-play-icon>@include('pages.ruqyah-player-icon', ['icon' => 'play'])</span>
                                <span data-pause-icon>@include('pages.ruqyah-player-icon', ['icon' => 'pause'])</span>
                            </button>
                            <button class="ra-icon-button" type="button" data-next aria-label="{{ $copy('ruqyah_audio.next') }}" disabled>@include('pages.ruqyah-player-icon', ['icon' => 'next'])</button>
                        </div>
                        <div class="ra-timeline">
                            <span data-elapsed aria-hidden="true">0:00</span>
                            <input type="range" data-seek min="0" max="0" value="0" step="0.1" aria-label="{{ $copy('ruqyah_audio.seek') }}" disabled>
                            <span data-duration aria-hidden="true">0:00</span>
                        </div>
                        <label class="ra-volume">
                            @include('pages.ruqyah-player-icon', ['icon' => 'volume'])
                            <span class="ra-sr-only">{{ $copy('ruqyah_audio.volume') }}</span>
                            <input type="range" data-volume min="0" max="100" value="100">
                        </label>
                    </div>
                </div>
            @else
                <p class="ra-message">{{ $copy('ruqyah_audio.empty') }}</p>
            @endif
        </div>
    </section>
@endsection
