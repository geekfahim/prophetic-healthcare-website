<section id="services">
  <div class="wrap">
    <div class="sec-head center rv"><div class="eyebrow">{{ $copy('home.our_services') }}</div><h2>{{ $copy('home.sunnah_based_care_with_the_same_attention') }}</h2><p>{{ $copy('home.before_every_session_we_listen_to_your') }}</p></div>
    <p class="notice service-notice">{{ config('prophetic.signs_notice.'.$locale) }}</p>
    @include('pages.service-cards')
    <p class="service-note">{{ config('prophetic.therapy_notice.'.$locale) }}</p>
  </div>
</section>
