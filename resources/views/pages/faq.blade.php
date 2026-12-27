@extends('layouts.frontend')

@section('content')
@include('pages.page-hero', ['title' => $copy('faq.frequently_asked_questions'), 'description' => $copy('faq.answers_to_common_questions_write_to_us')])
<section @include('pages.cms-style', ['slot' => 'content'])><div class="wrap" style="max-width:860px"><div class="faq">
    <details open class="rv"><summary>{{ $copy('faq.how_soon_does_hijama_help') }}</summary><div class="ans">{{ $copy('faq.it_depends_on_the_problem_complex_cases') }}</div></details>
    <details class="rv"><summary>{{ $copy('faq.how_much_does_hijama_cost') }}</summary><div class="ans">{{ $copy('faq.we_keep_costs_modest_and_they_vary') }}</div></details>
    <details class="rv"><summary>{{ $copy('faq.how_long_does_ruqyah_take') }}</summary><div class="ans">{{ $copy('faq.some_need_2_3_sessions_others_5') }}</div></details>
    <details class="rv"><summary>{{ $copy('faq.can_i_do_ruqyah_on_my_own') }}</summary><div class="ans">{{ $copy('faq.yes_alongside_sessions_we_give_home_routines') }}</div></details>
    <details class="rv"><summary>{{ $copy('faq.what_happens_in_the_free_consultation') }}</summary><div class="ans">{{ $copy('faq.in_15_20_minutes_we_listen_to') }}</div></details>
    <details class="rv"><summary>{{ $copy('faq.can_i_take_care_online') }}</summary><div class="ans">{{ $copy('faq.yes_we_offer_online_and_offline_ruqyah') }}</div></details></div><div style="margin-top:40px"><div class="notice rv"><b>ℹ️</b><span>{{ $copy('faq.ruqyah_and_hijama_are_not_a_substitute') }}</span></div></div></div></section>
@endsection
