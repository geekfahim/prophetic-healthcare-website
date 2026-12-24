@extends('layouts.frontend')

@push('head')
    <script defer src="{{ asset('frontend/js/ruqyah-audio.js') }}?v={{ filemtime(public_path('frontend/js/ruqyah-audio.js')) }}"></script>
@endpush

@section('content')
    @include('pages.page-hero', ['title' => __('nav.ruqyah-audio'), 'description' => __('meta.ruqyah-audio')])

    <section class="ruqyah-audio-library" aria-label="{{ __('ruqyah_audio.recordings') }}">
        <div class="wrap" data-ruqyah-audio data-titles-url="{{ route('ruqyah-audio.titles') }}"
             data-track-label="{{ __('ruqyah_audio.track_number', ['number' => ':number']) }}"
             data-play-label="{{ __('ruqyah_audio.play_title', ['title' => ':title']) }}">
            @if ($ruqyahAudio['playlist'])
                <div class="ruqyah-audio-grid">
                    <aside class="ruqyah-audio-player" data-track-player>
                        <span class="ruqyah-audio-player-label">{{ __('ruqyah_audio.player') }}</span>
                        <iframe id="ruqyah-video-player" data-youtube-player data-playlist="{{ $ruqyahAudio['id'] }}"
                                src="https://www.youtube.com/embed?{{ http_build_query(['listType' => 'playlist', 'list' => $ruqyahAudio['id'], 'enablejsapi' => 1, 'origin' => request()->getSchemeAndHttpHost(), 'playsinline' => 1, 'hl' => $locale], '', '&', PHP_QUERY_RFC3986) }}"
                                title="{{ __('ruqyah_audio.youtube_player') }}" referrerpolicy="strict-origin-when-cross-origin"
                                allow="autoplay; encrypted-media; picture-in-picture; fullscreen" allowfullscreen></iframe>
                        <p data-track-title dir="auto" aria-live="polite" hidden></p>
                        <audio controls preload="none" aria-label="{{ __('ruqyah_audio.player') }}" hidden></audio>
                        <p data-playback-error role="status" hidden>{{ __('ruqyah_audio.playback_error') }}</p>
                    </aside>
                    <div class="ruqyah-audio-list">
                        <div class="ruqyah-audio-search" data-track-search hidden>
                            <label for="track-search">{{ __('ruqyah_audio.search') }}</label>
                            <input id="track-search" type="search" autocomplete="off" placeholder="{{ __('ruqyah_audio.search_hint') }}">
                        </div>
                        <p data-track-loading role="status" hidden>{{ __('ruqyah_audio.loading_tracks') }}</p>
                        <p data-track-unavailable role="status" hidden>{{ __('ruqyah_audio.use_player') }}</p>
                        <p data-empty-search role="status" hidden>{{ __('ruqyah_audio.no_results') }}</p>
                        <ul data-track-list>
                            @foreach ($ruqyahAudio['tracks'] as $track)
                                <li data-track>
                                    <span data-title dir="auto">{{ $track['title'] }}</span>
                                    @if ($track['audio'])
                                        <a class="ruqyah-audio-action" href="{{ $track['audio'] }}" data-play aria-label="{{ __('ruqyah_audio.play_title', ['title' => $track['title']]) }}">
                                            @include('pages.button-icon', ['icon' => 'play']) {{ __('ruqyah_audio.play') }}
                                        </a>
                                    @else
                                        <a class="ruqyah-audio-action" href="{{ \App\Services\RuqyahPlaylist::watchUrl($track['id']) }}" data-video="{{ $track['id'] }}"
                                           aria-label="{{ __('ruqyah_audio.play_title', ['title' => $track['title']]) }}">
                                            @include('pages.button-icon', ['icon' => 'play']) {{ __('ruqyah_audio.play') }}
                                        </a>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                        <template data-track-template>
                            <li data-track>
                                <span data-title dir="auto"></span>
                                <a class="ruqyah-audio-action" data-video>
                                    @include('pages.button-icon', ['icon' => 'play']) {{ __('ruqyah_audio.play') }}
                                </a>
                            </li>
                        </template>
                    </div>
                </div>
            @else
                <p class="ruqyah-audio-empty">{{ __('ruqyah_audio.empty') }}</p>
            @endif
            @if ($ruqyahAudio['playlist'])
                <a class="ruqyah-audio-source" href="{{ $ruqyahAudio['playlist'] }}" target="_blank" rel="noopener noreferrer">{{ __('ruqyah_audio.youtube_playlist') }} <span aria-hidden="true">↗</span></a>
            @endif
        </div>
    </section>
@endsection
