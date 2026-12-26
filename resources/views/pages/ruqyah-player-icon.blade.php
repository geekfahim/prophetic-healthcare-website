<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($icon)
        @case('play')
            <path d="M8 5.5v13l11-6.5z" fill="currentColor" stroke="none"/>
            @break
        @case('pause')
            <path d="M8.5 6v12m7-12v12" stroke-width="3"/>
            @break
        @case('previous')
            <path d="M6 6v12m12-11-9 5 9 5z"/>
            @break
        @case('next')
            <path d="M18 6v12M6 7l9 5-9 5z"/>
            @break
        @case('volume')
            <path d="M4 9v6h4l4 4V5L8 9H4Zm12 0a4 4 0 0 1 0 6m2-8a7 7 0 0 1 0 10"/>
            @break
        @case('search')
            <circle cx="10.5" cy="10.5" r="5.5"/><path d="m15 15 4.5 4.5"/>
            @break
        @case('close')
            <path d="m6 6 12 12M18 6 6 18"/>
            @break
        @default
            <path d="M5 14v-2a7 7 0 0 1 14 0v2M5 14h3v5H6a1 1 0 0 1-1-1zm14 0h-3v5h2a1 1 0 0 0 1-1z"/>
    @endswitch
</svg>
