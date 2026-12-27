@extends('layouts.frontend')

@push('head')
  <script defer src="{{ asset('frontend/js/hero-carousel.js') }}?v={{ filemtime(public_path('frontend/js/hero-carousel.js')) }}"></script>
@endpush

@section('content')
<section @include('pages.cms-style', ['slot' => 'hero']) class="hero">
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
      @php
        $heroIntro = rtrim($copy('home.hero_heading_intro')).' ';
        $heroEnd = ' '.ltrim($copy('home.hero_heading_end'));
      @endphp
      <h1 aria-label="{{ $heroIntro . implode(', ', $heroTopics) . $heroEnd }}">
        <span data-l="{{ $locale }}">{{ $heroIntro }}<span class="hero-word-rotate" aria-hidden="true">@foreach ($heroTopics as $topic)<em>{{ $topic }}</em>@endforeach</span>{{ $heroEnd }}</span>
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
      <div class="mini hero-carousel" data-hero-carousel role="group" aria-label="{{ $copy('home.hero_carousel_label') }}">
          @foreach ([
              ['frontend/img/hijama-cups.webp', 'home.hijama_cups'],
              ['frontend/img/golden-quran.webp', 'home.golden_quran'],
              ['images/services/acupuncture.webp', 'home.acupuncture_equipment'],
              ['images/services/fire.webp', 'home.fire_cupping_equipment'],
          ] as [$image, $label])
              @php($slide = $cmsImage('hero', ['hijama', 'quran', 'acupuncture', 'fire'][$loop->index], $image))
              <img src="{{ $slide['url'] }}" alt="{{ $slide['alt'] ?: $copy($label) }}" decoding="async"
                   @class(['hero-carousel-slide', 'is-active' => $loop->first, 'is-acupuncture' => $loop->index === 2])
                   @unless($loop->first) aria-hidden="true" @endunless>
          @endforeach
          <div class="hero-carousel-controls" hidden>
              <button type="button" data-carousel-pause aria-label="{{ $copy('home.hero_carousel_pause') }}" aria-pressed="false">
                  <span data-pause-icon aria-hidden="true">Ⅱ</span>
                  <span data-play-icon aria-hidden="true" hidden>▶</span>
              </button>
              <button type="button" data-carousel-next aria-label="{{ $copy('home.hero_carousel_next') }}">@include('pages.button-icon', ['icon' => 'arrow'])</button>
          </div>
      </div>
    </div>
  </div>
  <div class="wave"></div>
</section>

<section @include('pages.cms-style', ['slot' => 'trust', 'baseStyle' => 'padding:0 0 10px']) class="strip">
  <div class="wrap"><div class="box rv">
    <div class="it"><b>{{ $copy('home.shar_i_method') }}</b><span>{{ $copy('home.quran_amp_authentic_hadith') }}</span></div>
    <div class="it"><b>{{ $copy('home.free_consultation') }}</b><span>{{ $copy('home.first_15_20_minutes') }}</span></div>
    <div class="it"><b>{{ $copy('home.privacy') }}</b><span>{{ $copy('home.your_information_is_amanah') }}</span></div>
    <div class="it"><b>{{ $copy('home.online_care') }}</b><span>{{ $copy('home.audio_amp_online_sessions') }}</span></div>
  </div></div>
</section>

{{-- Sections render in the order saved in the CMS. Edit their markup below. --}}
@foreach (\App\Services\CmsContent::homeSections($cmsSnapshot) as $item)
  @continue($item['hidden'])

  @switch($item['key'])
    @case('services')
      <section @include('pages.cms-style', ['slot' => 'services']) id="services">
        <div class="wrap">
          <div class="sec-head center rv"><div class="eyebrow">{{ $copy('home.our_services') }}</div><h2>{{ $copy('home.sunnah_based_care_with_the_same_attention') }}</h2><p>{{ $copy('home.before_every_session_we_listen_to_your') }}</p></div>
      {{--    <p class="notice service-notice">{{ config('prophetic.signs_notice.'.$locale) }}</p>--}}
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
                          <img src="{{ $cmsImage('services', $key, 'images/services/'.$key.'.webp')['url'] }}" alt="" width="448" height="276" loading="lazy">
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
                              @foreach (preg_split('/\R/u', $copy('home.'.$key.'_points'), -1, PREG_SPLIT_NO_EMPTY) as $point)
                                  <li>{{ $point }}</li>
                              @endforeach
                          </ul>
                          <span class="treatment-link" aria-hidden="true">{{ $copy('home.view_details') }} <span>↗</span></span>
                      </div>
                  </article>
              @endforeach
          </div>
      {{--    <p class="service-note">{{ config('prophetic.therapy_notice.'.$locale) }}</p>--}}
        </div>
      </section>
      @break

    @case('care')
      <section @include('pages.cms-style', ['slot' => 'care']) class="bg-mist">
        <div class="wrap abt">
          <div class="practitioner-portrait rv">
            @include('pages.practitioner-photo', ['portraitRegion' => 'care'])
            <div class="seal"><strong>{{ $copy('about.raqi_moin_uddin') }}</strong><small>{{ $copy('about.ruqyah_practitioner_gazipur') }}</small></div>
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
      @break

    @case('concerns')
      <section @include('pages.cms-style', ['slot' => 'concerns'])>
        <div class="wrap">
          <div class="sec-head center rv"><div class="eyebrow">{{ $copy('home.what_we_help_with') }}</div><h2>{{ $copy('home.are_you_experiencing_any_of_these') }}</h2></div>
      {{--    <p class="notice">{{ config('prophetic.signs_notice.'.$locale) }}</p>--}}
          <div class="tags rv" style="justify-content:center">
            <span class="tag">{{ $copy('home.jinn_sihr_amp_waswasa') }}</span><span class="tag">{{ $copy('home.evil_eye_effects') }}</span><span class="tag">{{ $copy('home.marital_discord') }}</span><span class="tag">{{ $copy('home.repeated_obstacles_in_marriage') }}</span><span class="tag">{{ $copy('home.stalled_livelihood_or_business') }}</span><span class="tag">{{ $copy('home.difficulty_conceiving') }}</span><span class="tag">{{ $copy('home.body_pain') }}</span><span class="tag">{{ $copy('home.breathing_difficulty') }}</span><span class="tag">{{ $copy('home.skin_amp_hair_problems') }}</span><span class="tag">{{ $copy('home.gym_injuries') }}</span>
          </div>
          <div style="margin:34px auto 0;max-width:860px"><div class="notice rv"><b>ℹ️</b><span>{{ $copy('home.ruqyah_and_hijama_are_not_a_substitute') }}</span></div></div>
        </div>
      </section>
      @break

    @case('daily')
      <section @include('pages.cms-style', ['slot' => 'daily']) class="bg-mist">
        <div class="wrap">
          <div class="sec-head center rv"><div class="eyebrow">{{ $copy('home.at_home_too') }}</div><h2>{{ $copy('home.daily_practice_alongside_treatment') }}</h2><p>{{ $copy('home.so_you_can_continue_care_between_sessions') }}</p></div>
          <div class="grid g3">
            <div id="audio" class="card rv"><div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m10 8 6 4-6 4z"/></svg></div><h3>{{ $copy('home.ruqyah_audio') }}</h3><p>{{ $copy('home.regular_ruqyah_audio_listening_with_online_and') }}</p>
              <a class="service-enquiry" href="{{ $whatsapp }}?text={{ rawurlencode($copy('home.ruqyah_audio')) }}">{{ $copy('home.audio_link') }}</a></div>
            <div class="card rv" id="supplements"><div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.5 19 2c1 2 2 4.2 2 8 0 5.5-4.8 10-10 10z"/><path d="M2 21c0-3 1.9-5.4 5-6"/></svg></div><h3>{{ $copy('home.ruqyah_supplements') }}</h3><p>{{ $copy('home.natural_supplements_in_the_prophetic_medicine_tradition') }}</p>
              <a class="service-enquiry" href="{{ route('supplements') }}">{{ $copy('supplement.browse') }}</a></div>
            <div class="card rv"><div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m8 12 3 3 5-6"/></svg></div><h3>{{ $copy('home.self_diagnosis') }}</h3><p>{{ $copy('home.check_common_signs_to_get_an_initial') }}</p>
              <a class="service-enquiry" href="{{ route('survey') }}">{{ $copy('survey.open') }} <span class=""></span></a></div>
          </div>
        </div>
      </section>
      @break

    @case('transparency')
      <section @include('pages.cms-style', ['slot' => 'transparency'])>
        <div class="wrap">
          <div class="sec-head center rv"><div class="eyebrow">{{ $copy('home.transparency') }}</div><h2>{{ $copy('home.how_long_might_it_take') }}</h2><p>{{ $copy('home.everyone_s_case_is_different_this_is') }}</p></div>
          <div class="grid g3" style="grid-template-columns:repeat(auto-fit,minmax(300px,1fr));max-width:900px;margin-inline:auto">
            <div class="card rv"><div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2.7s7 7 7 12a7 7 0 0 1-14 0c0-5 7-12 7-12z"/></svg></div><h3>{{ $copy('home.hijama_3_4_sessions') }}</h3><p>{{ $copy('home.usually_about_21_days_apart_complex_cases') }}</p></div>
            <div class="card rv"><div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20V3H6.5A2.5 2.5 0 0 0 4 5.5z"/></svg></div><h3>{{ $copy('home.ruqyah_2_7_sessions') }}</h3><p>{{ $copy('home.some_need_only_2_3_sessions_others') }}</p></div>
          </div>
        </div>
      </section>
      @break

    @case('process')
      <section @include('pages.cms-style', ['slot' => 'process']) class="bg-mist">
        <div class="wrap">
          <div class="sec-head center rv"><div class="eyebrow">{{ $copy('home.how_it_works') }}</div><h2>{{ $copy('home.a_simple_four_step_process') }}</h2></div>
          <div class="steps2">
            <div class="st rv"><div class="n"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg></div><h3>{{ $copy('home.appointment') }}</h3><p>{{ $copy('home.book_online_by_phone_or_on_whatsapp') }}</p></div>
            <div class="st rv"><div class="n"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a8 8 0 0 1-11.6 7.1L3 21l1.9-5.4A8 8 0 1 1 21 12z"/></svg></div><h3>{{ $copy('home.free_consultation') }}</h3><p>{{ $copy('home.15_20_minutes_of_careful_listening_to') }}</p></div>
            <div class="st rv"><div class="n"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20V3H6.5A2.5 2.5 0 0 0 4 5.5z"/></svg></div><h3>{{ $copy('home.treatment') }}</h3><p>{{ $copy('home.ruqyah_hijama_or_massage_therapy_or_a') }}</p></div>
            <div class="st rv"><div class="n"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8z"/></svg></div><h3>{{ $copy('home.routine_amp_follow_up') }}</h3><p>{{ $copy('home.home_routines_audio_and_guidance_detail') }}</p></div>
          </div>
        </div>
      </section>
      @break

    @case('verse')
      <section @include('pages.cms-style', ['slot' => 'verse', 'baseStyle' => 'position:relative;overflow:hidden']) class="bg-navy">
        <div style="position:absolute;inset:0;background:url({{ asset('frontend/assets/pattern.svg') }}) 0 0/360px;opacity:.5"></div>
        <div class="wrap quote rv" style="position:relative">
          <div class="q-ar"><span lang="ar" dir="rtl" class="ar">وَنُنَزِّلُ مِنَ الْقُرْآنِ مَا هُوَ شِفَاءٌ وَرَحْمَةٌ لِّلْمُؤْمِنِينَ</span></div>
          <p>{{ $copy('home.and_we_send_down_of_the_quran') }}</p>
          <cite>{{ $copy('ui.verse') }}</cite>
        </div>
      </section>
      @break

    @case('experiences')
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

      <section @include('pages.cms-style', ['slot' => 'experiences']) id="experiences">
        <div class="wrap">
          <div class="sec-head center rv"><div class="eyebrow">{{ $copy('home.patient_experiences') }}</div><h2>{{ $copy('home.hear_it_from_them') }}</h2><p>{{ $copy('home.our_youtube_playlist_has_video_reviews_from') }}</p></div>
          <div style="text-align:center" class="rv"><a class="btn btn-primary" href="{{ $social['reviews'] }}" target="_blank" rel="noopener">@include('pages.button-icon', ['icon' => 'play']) {{ $copy('home.watch_video_reviews') }}</a></div>
        </div>
      </section>
      @break

    @case('blog')
      <section @include('pages.cms-style', ['slot' => 'blog']) class="blog-preview" aria-labelledby="blog-title">
        <div class="wrap">
          <div class="blog-heading">
            <div>
              <div class="eyebrow">{{ $copy('nav.blog') }}</div>
              <h2 id="blog-title">{{ $copy('home.guides') }}</h2>
            </div>
            <a class="btn btn-line" href="{{ route('blog') }}">@include('pages.button-icon', ['icon' => 'arrow']) {{ $copy('home.all_guides') }}</a>
          </div>
          @include('pages.blog-guides')
        </div>
      </section>
      @break

    @case('faq')
      <section @include('pages.cms-style', ['slot' => 'faq']) class="bg-mist">
        <div class="wrap faq-split">
          <div class="rv">
            <div class="eyebrow">{{ $copy('home.faq') }}</div>
            <h2 style="font-size:clamp(28px,3.6vw,40px);margin-bottom:14px">{{ $copy('home.common_questions') }}</h2>
            <p style="color:var(--muted);margin-bottom:24px">{{ $copy('home.have_more_questions_ask_us_directly_on') }}</p>
            <a class="btn btn-line" href="{{ route('faq') }}">@include('pages.button-icon', ['icon' => 'help']) {{ $copy('home.see_all_faqs') }}</a>
          </div>
          <div class="faq">

          <details open class="rv"><summary>{{ $copy('home.how_soon_does_hijama_help') }}</summary><div class="ans">{{ $copy('home.it_depends_on_the_problem_complex_cases') }}</div></details>

          <details class="rv"><summary>{{ $copy('home.how_long_does_ruqyah_take') }}</summary><div class="ans">{{ $copy('home.some_need_2_3_sessions_others_5') }}</div></details>

          <details class="rv"><summary>{{ $copy('home.can_i_do_ruqyah_on_my_own') }}</summary><div class="ans">{{ $copy('home.yes_alongside_sessions_we_give_home_routines') }}</div></details>
          <details class="rv"><summary>{{ $copy('home.home_visit') }}</summary><div class="ans">{{ $copy('home.home_visit_info') }}</div></details>
          </div>
        </div>
      </section>
      @break

    @case('booking')
      <section @include('pages.cms-style', ['slot' => 'booking'])>
        <div class="wrap"><div class="cta-band rv"><h2>{{ $copy('home.book_today_with_trust_in_allah') }}</h2><p>{{ $copy('home.start_with_a_free_15_20_minute') }}</p><div class="row">
      <a class="btn btn-mint" href="{{ route('contact') }}">@include('pages.button-icon', ['icon' => 'calendar']) {{ $copy('home.book_appointment') }}</a>
      <a class="btn btn-ghost" id="ctaWa" href="{{ $whatsapp }}" target="_blank" rel="noopener">@include('pages.wa-icon') {{ $copy('home.chat_on_whatsapp') }}</a></div></div></div>
      </section>
      @break
  @endswitch
@endforeach
@endsection
