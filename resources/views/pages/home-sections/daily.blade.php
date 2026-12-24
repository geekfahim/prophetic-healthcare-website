<section class="bg-mist">
  <div class="wrap">
    <div class="sec-head center rv"><div class="eyebrow">{{ $copy('home.at_home_too') }}</div><h2>{{ $copy('home.daily_practice_alongside_treatment') }}</h2><p>{{ $copy('home.so_you_can_continue_care_between_sessions') }}</p></div>
    <div class="grid g3">
      <div id="audio" class="card rv"><div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m10 8 6 4-6 4z"/></svg></div><h3>{{ $copy('home.ruqyah_audio') }}</h3><p>{{ $copy('home.regular_ruqyah_audio_listening_with_online_and') }}</p>
        <a class="service-enquiry" href="{{ $whatsapp }}?text={{ rawurlencode($copy('home.ruqyah_audio')) }}">{{ $copy('home.audio_link') }}</a></div>
      <div class="card rv" id="supplements"><div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.5 19 2c1 2 2 4.2 2 8 0 5.5-4.8 10-10 10z"/><path d="M2 21c0-3 1.9-5.4 5-6"/></svg></div><h3>{{ $copy('home.ruqyah_supplements') }}</h3><p>{{ $copy('home.natural_supplements_in_the_prophetic_medicine_tradition') }}</p>
        <a class="service-enquiry" href="{{ route('supplements') }}">{{ $copy('supplement.browse') }}</a></div>
      <div class="card rv"><div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m8 12 3 3 5-6"/></svg></div><h3>{{ $copy('home.self_diagnosis') }}</h3><p>{{ $copy('home.check_common_signs_to_get_an_initial') }}</p>
        <a class="service-enquiry" href="{{ route('survey') }}">{{ __('survey.open') }} <span class=""></span></a></div>
    </div>
  </div>
</section>
