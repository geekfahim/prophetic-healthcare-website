@env('local')
  <div class="clinic-figures">
    <dl class="wrap">
      @foreach (['clients' => ['11,000', '+'], 'rating' => ['4.9', '★'], 'years' => ['10', '+'], 'success' => ['100', '%']] as $metric => [$value, $suffix])
        <div class="figure">
          <dt>
            <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              @switch($metric)
                @case('clients')
                  <circle cx="24" cy="15" r="7"/>
                  <path d="M11 39a13 12 0 0 1 26 0M12 12a6 6 0 0 0 0 12M36 12a6 6 0 0 1 0 12M3 36q0-7 8-8m34 8q0-7-8-8"/>
                  @break
                @case('rating')
                  <path d="M34 36H20l-10 6v-7a7 7 0 0 1-5-7V14a7 7 0 0 1 7-7h24a7 7 0 0 1 7 7v14a8 8 0 0 1-9 8Z"/>
                  <path d="m24 12 3 6 7 1-5 5 1 7-6-3-6 3 1-7-5-5 7-1Z"/>
                  @break
                @case('years')
                  <rect x="6" y="9" width="36" height="32" rx="6"/>
                  <path d="M15 5v8m18-8v8M6 19h36M16 29l5 5 11-10"/>
                  @break
                @case('success')
                  <path d="M24 43C17 37 5 29 5 17 5 6 18 3 24 13 30 3 43 6 43 17c0 12-12 20-19 26Z"/>
                  <path d="m16 23 6 6 10-11"/>
              @endswitch
            </svg>
            {{ __('home.figures_'.$metric) }}
          </dt>
          <dd><span class="figure-value">{{ $value }}</span><span class="figure-unit">{{ $suffix }}</span></dd>
        </div>
      @endforeach
    </dl>
  </div>
@endenv

<section id="experiences">
  <div class="wrap">
    <div class="sec-head center rv"><div class="eyebrow">{{ $copy('home.patient_experiences') }}</div><h2>{{ $copy('home.hear_it_from_them') }}</h2><p>{{ $copy('home.our_youtube_playlist_has_video_reviews_from') }}</p></div>
    <div style="text-align:center" class="rv"><a class="btn btn-primary" href="{{ $social['reviews'] }}" target="_blank" rel="noopener">@include('pages.button-icon', ['icon' => 'play']) {{ $copy('home.watch_video_reviews') }}</a></div>
  </div>
</section>
