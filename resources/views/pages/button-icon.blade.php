<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($icon)
        @case('calendar')
            <rect x="3" y="5" width="18" height="16" rx="3"/>
            <path d="M7 3v4m10-4v4M3 10h18m-12 5 2 2 4-4"/>
            @break
        @case('play')
            <circle cx="12" cy="12" r="9"/>
            <path d="M10 8.5v7l5-3.5z" fill="currentColor" stroke="none"/>
            @break
        @case('help')
            <circle cx="12" cy="12" r="9"/>
            <path d="M9 9a3 3 0 1 1 4.5 2.6Q12 12.4 12 14m0 3h.01"/>
            @break
        @case('down')
            <path d="M12 4v16m-7-7 7 7 7-7"/>
            @break
        @case('back')
            <path d="M20 12H4m7-7-7 7 7 7"/>
            @break
        @case('repeat')
            <path d="M3 12a9 9 0 1 1 2.6 6.4M3 5v7h7"/>
            @break
        @case('info')
            <circle cx="12" cy="12" r="9"/>
            <path d="M12 11v5m0-8h.01"/>
            @break
        @case('list')
            <rect x="5" y="3" width="14" height="18" rx="2"/>
            <path d="M9 8h6m-6 4h6m-6 4h6"/>
            @break
        @case('chat')
            <path d="M5 18l-2 3v-6a8.5 8.5 0 1 1 5.5 4.5L5 18Z"/>
            <path d="M8 12h8"/>
            @break
        @case('check')
            <path d="m5 12 4 4L19 6"/>
            @break
        @default
            <path d="M4 12h16m-7-7 7 7-7 7"/>
    @endswitch
</svg>
