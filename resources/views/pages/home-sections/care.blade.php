<section class="bg-mist">
  <div class="wrap abt">
    <div class="practitioner-portrait rv">
      @include('pages.practitioner-photo')
      <div class="seal"><strong>{{ __('about.raqi_moin_uddin') }}</strong><small>{{ __('about.ruqyah_practitioner_gazipur') }}</small></div>
    </div>
    <div class="rv">
      <div class="eyebrow">{{ $copy('home.why_choose_us') }}</div>
      <h2>{{ $copy('home.listen_first_then_treat') }}</h2>
      <p class="lead">{{ $copy('home.raqi_moin_uddin_listens_carefully_to_each') }}</p>
      <div class="pill-grid">
        <div class="pill"><i><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20V3H6.5A2.5 2.5 0 0 0 4 5.5z"/></svg></i>{{ $copy('home.only_quran_amp_sunnah_no_amulets_or') }}</div>
        <div class="pill"><i><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></i>{{ $copy('home.your_information_is_an_amanah') }}</div>
        <div class="pill"><i><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a8 8 0 0 1-11.6 7.1L3 21l1.9-5.4A8 8 0 1 1 21 12z"/></svg></i>{{ $copy('home.home_routines_audio_and_guidance') }}</div>
        <div class="pill"><i><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8z"/></svg></i>{{ $copy('home.free_first_consultation_flexible_payment') }}</div>
      </div>
      <a class="btn btn-primary" href="{{ route('about') }}">@include('pages.button-icon', ['icon' => 'arrow']) {{ $copy('home.about_us') }}</a>
    </div>
  </div>
</section>
