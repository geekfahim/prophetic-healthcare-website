@extends('layouts.frontend')

@push('head')
  <script defer src="{{ asset('frontend/js/hero-carousel.js') }}?v={{ filemtime(public_path('frontend/js/hero-carousel.js')) }}"></script>
@endpush

@section('content')
<section class="hero">
  @include('pages.hero-particles')
  <div class="wrap">
    <div>
      <div class="kicker"><i></i>{{ $copy('home.gazipur_quran_amp_authentic_sunnah_based') }}</div>
      <div class="bismillah ar"><span lang="ar" dir="rtl" class="ar">بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ</span></div>
      @php
        $heroTopics = [
            $copy('home.hero_heading_highlight'),
            $copy('home.hero_heading_physical'),
            $copy('home.hero_heading_mental'),
            $copy('home.hero_heading_evil_eye'),
        ];
      @endphp
      <h1 aria-label="{{ $copy('home.hero_heading_intro') . implode(', ', $heroTopics) . $copy('home.hero_heading_end') }}">
        <span data-l="{{ $locale }}">{{ $copy('home.hero_heading_intro') }}<span class="hero-word-rotate" aria-hidden="true">@foreach ($heroTopics as $topic)<em>{{ $topic }}</em>@endforeach</span>{{ $copy('home.hero_heading_end') }}</span>
      </h1>
      <p class="lead">{{ $copy('home.hijama_shar_i_ruqyah_and_massage_therapy') }}</p>
      <div class="ctas">
        <a class="btn btn-mint" href="{{ route('contact') }}">@include('pages.button-icon', ['icon' => 'calendar']) {{ $copy('home.book_online') }}</a>
        <a class="btn btn-ghost" id="heroWa" href="{{ $whatsapp }}" target="_blank" rel="noopener">@include('pages.wa-icon') {{ $copy('home.chat_on_whatsapp') }}</a>
      </div>
      <div class="chips">
        <span class="chip"><i></i>{{ $copy('home.free_15_20_min_consultation') }}</span>
        <span class="chip"><i></i>{{ $copy('home.no_amulets') }}</span>
        <span class="chip"><i></i>{{ $branches['gazipur']['hours'][$locale] }}</span>
      </div>
    </div>
    <div class="hero-art">
      <div class="main"><img src="{{ ($cmsSnapshot['hero_image'] ?? null) ? route('media.image', $cmsSnapshot['hero_image']) : asset('frontend/img/ruqyah_session_mic.png') }}" alt="{{ $cmsHeroAlt ?? $copy('home.ruqyah_scene') }}" width="1122" height="1402" fetchpriority="high"></div>
      <div class="badge b2"><b><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg></b><span data-l="{{ $locale }}">{{ $copy('home.100_shar_i_br_method_0') }}<br>{{ $copy('home.100_shar_i_br_method_2') }}</span></div>
      <div class="badge"><b><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></b><span data-l="{{ $locale }}">{{ $copy('home.your_details_br_stay_private_0') }}<br>{{ $copy('home.your_details_br_stay_private_2') }}</span></div>
      @include('pages.hero-carousel')
    </div>
  </div>
  <div class="wave"></div>
</section>

<section class="strip" style="padding:0 0 10px">
  <div class="wrap"><div class="box rv">
    <div class="it"><b>{{ $copy('home.shar_i_method') }}</b><span>{{ $copy('home.quran_amp_authentic_hadith') }}</span></div>
    <div class="it"><b>{{ $copy('home.free_consultation') }}</b><span>{{ $copy('home.first_15_20_minutes') }}</span></div>
    <div class="it"><b>{{ $copy('home.privacy') }}</b><span>{{ $copy('home.your_information_is_amanah') }}</span></div>
    <div class="it"><b>{{ $copy('home.online_care') }}</b><span>{{ $copy('home.audio_amp_online_sessions') }}</span></div>
  </div></div>
</section>

@foreach (\App\Services\CmsContent::homeSections($cmsSnapshot) as $item)
  @unless ($item['hidden'])
    @include('pages.home-sections.'.$item['key'])
  @endunless
@endforeach
@endsection
