<div class="welcome-audio-controls" data-welcome-audio hidden role="group"
     aria-label="{{ __('welcome-audio.title') }}" data-url="{{ $welcomeAudio['url'] }}"
     data-volume="{{ $welcomeAudio['volume'] }}" data-delay="{{ $welcomeAudio['delay'] }}"
     data-frequency="{{ $welcomeAudio['frequency'] }}">
    <audio preload="none" aria-hidden="true"></audio>
    <button type="button" data-audio-play aria-label="{{ __('welcome-audio.play') }}"
            data-play-label="{{ __('welcome-audio.play') }}" data-pause-label="{{ __('welcome-audio.pause') }}">
        <svg viewBox="0 0 24 24" aria-hidden="true" fill="currentColor">
            <path data-icon-play d="M8 5v14l12-7z"/>
            <path data-icon-pause d="M6 5h4v14H6zm8 0h4v14h-4z" hidden/>
        </svg>
    </button>
    <button type="button" data-audio-mute aria-label="{{ __('welcome-audio.mute') }}" aria-pressed="false">
        <svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 9h4l5-4v14l-5-4H3z"/>
            <path data-icon-sound d="M15.5 9a4 4 0 0 1 0 6m3-8a7 7 0 0 1 0 10"/>
            <path data-icon-muted d="m16 10 4 4m0-4-4 4" hidden/>
        </svg>
    </button>
</div>
