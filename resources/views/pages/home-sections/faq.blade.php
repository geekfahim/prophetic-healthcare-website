<section class="bg-mist">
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
