<div class="service-grid">
    @foreach ([
      ['jinn', 'shar_i_ruqyah', route('ruqyah').'#jinn', 'M12 6Q7 3 2 5v14q5-2 10 1 5-3 10-1V5q-5-2-10 1v14M6 9l2 1m8 0 2-1'],
      ['wet', 'hijama_cupping_therapy', route('hijama').'#wet-cupping', 'M3 19h18M5 19l2-11q5-4 10 0l2 11M12 6V3M10 3h4'],
      ['massage', 'massage_therapy', route('massage'), 'M3 17Q7 13 12 17T21 17M3 12Q7 8 12 12T21 12M3 7Q7 3 12 7T21 7'],
      ['dry', 'dry', route('hijama').'#dry-cupping', 'M2 18h20M4 18V9a8 6 0 0 1 16 0v9M12 15V8m-3 3 3-3 3 3'],
      ['fire', 'fire', route('hijama').'#fire-cupping', 'M12 2C14 9 3 10 6 17a7 7 0 0 0 13-4L16 8v4Q16 5 12 2ZM12 20q-4-2 0-7 4 5 0 7'],
      ['gliding', 'gliding', route('massage').'#massage-cupping', 'M12 2Q5 11 5 15a7 7 0 0 0 14 0Q19 11 12 2ZM9 15q0 3 3 3'],
      ['pressure', 'pressure', route('massage').'#acupressure', 'M12 3a9 9 0 1 1-.01 0M12 7a5 5 0 1 1-.01 0M12 11v2'],
      ['relax', 'relax', route('massage').'#relaxation', 'M12 20Q2 19 2 9q8 0 10 11 2-11 10-11 0 10-10 11ZM7 10l5-7 5 7'],
      ['eye', 'eye', route('ruqyah').'#evil-eye', 'M2 12Q12-3 22 12 12 27 2 12ZM12 8a4 4 0 1 1-.01 0'],
      ['daily', 'daily', route('ruqyah').'#daily-life', 'M4 4h16q2 0 2 2v10q0 2-2 2H9l-5 4v-4q-2 0-2-2V6q0-2 2-2ZM7 9h10M7 13h6'],
      ['audio', 'ruqyah_audio', route('home').'#audio', 'M3 16v-5a9 9 0 0 1 18 0v5M3 13h4v7H5q-2 0-2-2ZM21 13h-4v7h2q2 0 2-2Z'],
      ['supplements', 'ruqyah_supplements', route('supplements'), 'M4 20Q7 11 16 8M6 16Q1 5 21 3q0 19-15 13Z'],
    ] as [$key, $title, $url, $icon])
        <article class="treatment rv">
            <div class="treatment-photo">
                <img src="{{ asset('images/services/'.$key.'.webp') }}" alt="" width="448" height="276" loading="lazy">
            </div>
            <div class="treatment-body">
                <div class="treatment-index" aria-hidden="true">
                    <span>{{ __('home.service_numbers')[$loop->index] }}</span>
                    <svg class="treatment-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                        <path d="{{ $icon }}"/>
                    </svg>
                </div>
                <h3><a href="{{ $url }}">{{ $copy('home.'.$title) }}</a></h3>
                <p>{{ $copy('home.'.$key.'_info') }}</p>
                <ul>
                    @foreach (__('home.'.$key.'_points') as $point)
                        <li>{{ $point }}</li>
                    @endforeach
                </ul>
                <span class="treatment-link" aria-hidden="true">{{ $copy('home.view_details') }} <span>↗</span></span>
            </div>
        </article>
    @endforeach
</div>
