@extends('layouts.frontend')

@section('content')
@include('pages.page-hero', ['title' => $copy('faq.frequently_asked_questions'), 'description' => $copy('faq.answers_to_common_questions_write_to_us')])
<section @include('pages.cms-style', ['slot' => 'content'])>
    <div class="wrap" style="max-width:860px">
        <div class="faq">
            @foreach (config('search-content.faq') as [$question, $answer])
                <details class="rv" @if ($loop->first) open @endif>
                    <summary>{{ $copy($question) }}</summary>
                    <div class="ans">{{ $copy($answer) }}</div>
                </details>
            @endforeach
        </div>
        <div style="margin-top:40px">
            <div class="notice rv"><b>ℹ️</b><span>{{ $copy('faq.ruqyah_and_hijama_are_not_a_substitute') }}</span></div>
        </div>
    </div>
</section>
@endsection
