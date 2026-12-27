@extends('layouts.frontend')

@section('content')
@include('pages.page-hero', ['title' => $copy('about.about_us'), 'description' => $copy('about.a_trusted_address_in_gazipur_for_prophetic')])

<section @include('pages.cms-style', ['slot' => 'intro'])><div class="wrap split">
  <div class="rv"><div class="eyebrow">{{ $copy('about.who_we_are') }}</div>
    <h2>{{ $copy('about.seeking_healing_through_the_sunnah') }}</h2>
    <p>{{ $copy('about.gazipur_ruqyah_amp_hijama_center_prophetic_health') }}</p>
    <p style="margin-top:14px">{{ $copy('about.we_treat_everyone_who_comes_to_us') }}</p>
  </div>
  <div class="session-photo rv">
    <img src="{{ $cmsImage('intro', 'session', 'frontend/img/ruqyah-session.webp')['url'] }}" width="1122" height="1402" loading="lazy" alt="{{ $copy('home.ruqyah_scene') }}">
  </div>
</div></section>

<section @include('pages.cms-style', ['slot' => 'practitioner']) class="bg-mist"><div class="wrap practitioner-profile">
  <div class="practitioner-portrait rv">
    @include('pages.practitioner-photo', ['portraitRegion' => 'practitioner'])
  </div>
  <div>
  <div class="sec-head rv"><div class="eyebrow">{{ $copy('about.your_practitioner') }}</div><h2>{{ $copy('about.raqi_moin_uddin') }}</h2><p>{{ $copy('about.ruqyah_practitioner_gazipur') }}</p></div>
  <div class="practitioner-services">
    <div class="card rv"><div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a8 8 0 0 1-11.6 7.1L3 21l1.9-5.4A8 8 0 1 1 21 12z"/></svg></div><h3>{{ $copy('about.careful_listening') }}</h3><p>{{ $copy('about.your_history_and_symptoms_are_heard_with') }}</p></div>
    <div class="card rv"><div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20V3H6.5A2.5 2.5 0 0 0 4 5.5z"/></svg></div><h3>{{ $copy('about.shar_i_ruqyah') }}</h3><p>{{ $copy('about.ruqyah_with_the_quran_and_prophetic_duas') }}</p></div>
    <div class="card rv"><div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8z"/></svg></div><h3>{{ $copy('about.home_guidance') }}</h3><p>{{ $copy('about.home_routines_audio_and_advice') }}</p></div>
  </div>
  </div>
</div></section>

<section @include('pages.cms-style', ['slot' => 'principles'])><div class="wrap">
  <div class="sec-head center rv"><div class="eyebrow">{{ $copy('about.our_principles') }}</div><h2>{{ $copy('about.the_values_we_work_by') }}</h2></div>
  <div class="grid g3">
    <div class="card rv"><div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20V3H6.5A2.5 2.5 0 0 0 4 5.5z"/></svg></div><h3>{{ $copy('about.quran_amp_sunnah') }}</h3><p>{{ $copy('about.only_the_quran_and_authentic_sunnah_no') }}</p></div>
    <div class="card rv"><div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></div><h3>{{ $copy('about.confidentiality') }}</h3><p>{{ $copy('about.your_information_stays_fully_private') }}</p></div>
    <div class="card rv"><div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg></div><h3>{{ $copy('about.honesty_amp_transparency') }}</h3><p>{{ $copy('about.no_guarantees_we_openly_share_rough_timelines') }}</p></div>
  </div>
</div></section>
<section @include('pages.cms-style', ['slot' => 'booking', 'baseStyle' => 'padding-top:0'])><div class="wrap"><div class="cta-band rv"><h2>{{ $copy('about.talk_to_us') }}</h2><p>{{ $copy('about.reach_out_with_any_question_we_re') }}</p><div class="row">
<a class="btn btn-mint" href="{{ route('contact') }}">@include('pages.button-icon', ['icon' => 'calendar']) {{ $copy('about.book_appointment') }}</a>
<a class="btn btn-ghost" id="ctaWa" href="{{ $whatsapp }}" target="_blank" rel="noopener">@include('pages.wa-icon') {{ $copy('about.chat_on_whatsapp') }}</a></div></div></div></section>
@endsection
