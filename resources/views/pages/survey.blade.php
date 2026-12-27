@extends('layouts.frontend')

@push('head')
    <link rel="stylesheet" href="{{ asset('frontend/css/survey.css') }}?v={{ filemtime(public_path('frontend/css/survey.css')) }}">
    <script defer src="{{ asset('frontend/js/survey.js') }}?v={{ filemtime(public_path('frontend/js/survey.js')) }}"></script>
@endpush

@section('content')
<section @include('pages.cms-style', ['slot' => 'content']) class="survey">
    <div class="wrap">
        <div class="survey-layout">
            <aside>
                <a href="{{ route('ruqyah') }}">← {{ $copy('nav.ruqyah') }}</a>
                <h1>{{ $copy('nav.survey') }}</h1>
                <p>{{ $copy('meta.survey') }}</p>
                <p class="survey-note">{{ $copy('prophetic.signs_notice') }} {{ $copy('survey.notice') }}</p>
            </aside>
            <div class="survey-panel" id="survey-panel" tabindex="-1" data-csrf="{{ csrf_token() }}"
                 data-error-text="{{ $copy('survey-editor.failure') }}" data-stale-text="{{ $copy('survey-editor.changed') }}">
                <noscript>{{ $copy('survey.js') }}</noscript>
                <div data-step="topics">
                    <h2>{{ $copy('survey.choose') }}</h2>
                    <div class="survey-topics">
                        @forelse ($surveyCategories as $topic)
                            <button type="button" data-topic="{{ $loop->index }}">
                                <span class="survey-topic-icon" aria-hidden="true">@include('pages.button-icon', ['icon' => $topic['guardian'] ? 'chat' : 'list'])</span>
                                <b>{{ $topic['title'] }}</b>
                                <span class="survey-topic-arrow" aria-hidden="true">@include('pages.button-icon', ['icon' => 'arrow'])</span>
                            </button>
                        @empty
                            <p>{{ $copy('survey-editor.empty') }}</p>
                        @endforelse
                    </div>
                </div>
                <div id="survey-topic" hidden></div>
                <p id="survey-error" role="alert" hidden></p>
                <form data-step="profile" hidden autocomplete="off" method="post">
                    <h2 data-adult>{{ $copy('survey.begin') }}</h2>
                    <div data-child hidden>
                        <h2>{{ $copy('survey.guardian') }}</h2>
                        <p>{{ $copy('survey.adult') }}</p>
                    </div>
                    @if ($cmsPreview)
                        <p>{{ $copy('survey-editor.preview_anonymous') }}</p>
                    @else
                        <p>{{ $copy('survey-editor.contact_notice') }} <a href="{{ route('privacy') }}">{{ $copy('nav.privacy') }}</a></p>
                        <fieldset class="survey-contact" data-contact-fields>
                            <div class="fld">
                                <label for="survey-name">{{ $copy('survey.name') }}</label>
                                <input id="survey-name" name="name" maxlength="120" autocomplete="name" required>
                            </div>
                            <div class="fld">
                                <label for="survey-phone">{{ $copy('survey.phone') }}</label>
                                <input id="survey-phone" name="phone" type="tel" maxlength="40" autocomplete="tel" required>
                            </div>
                            <label class="survey-consent"><input type="checkbox" name="consent" value="1" required> {{ $copy('survey-editor.contact_consent') }}</label>
                        </fieldset>
                    @endif
                    <div class="survey-actions">
                        <button class="btn btn-line" type="button" data-back>@include('pages.button-icon', ['icon' => 'back']) {{ $copy('survey.back') }}</button>
                        <button class="btn btn-primary" type="submit">@include('pages.button-icon', ['icon' => 'arrow']) {{ $copy('survey.begin') }}</button>
                    </div>
                </form>
                <form data-step="questions" hidden method="post" autocomplete="off">
                    <div class="survey-count">{{ $copy('survey.progress') }} <span id="question-count"></span></div>
                    <progress max="1" value="0" aria-label="{{ $copy('survey.progress') }}"></progress>
                    <p>{{ $copy('survey.period') }}</p>
                    <fieldset>
                        <legend aria-live="polite"></legend>
                        <div data-survey-choices></div>
                    </fieldset>
                    <div class="survey-actions">
                        <button class="btn btn-line" type="button" data-back>@include('pages.button-icon', ['icon' => 'back']) {{ $copy('survey.back') }}</button>
                        <button class="btn btn-primary" type="submit" disabled>@include('pages.button-icon', ['icon' => 'arrow'])
                            <span data-next>{{ $copy('survey.next') }}</span>
                            <span data-finish hidden>{{ $copy('survey.finish') }}</span>
                        </button>
                    </div>
                </form>
                <div data-step="results" hidden>
                    <h2>{{ $copy('survey-editor.assessment') }}</h2>
                    <p class="survey-disclaimer">{{ $copy('prophetic.signs_notice') }} {{ $copy('survey.notice') }}</p>
                    <div class="survey-totals">
                        <div><strong data-percentage></strong><span data-points></span> {{ $copy('survey-editor.scored_points') }}</div>
                        @foreach (['yes','no'] as $choice)
                            <div><strong data-count="{{ $choice }}"></strong>{{ $copy('survey.'.$choice) }}</div>
                        @endforeach
                    </div>
                    <div class="survey-range" data-result-range>
                        <h3 data-result-title></h3>
                        <p data-result-description></p>
                        <p data-result-recommendation></p>
                    </div>
                    <ul data-result-tips hidden></ul>
                    <details><summary>{{ $copy('survey.review') }}</summary><ol></ol></details>
                    <div class="survey-actions">
                        <a href="#doctor">{{ $copy('survey.doctor') }}</a>
                        <a class="btn btn-primary" data-result-cta hidden>@include('pages.button-icon', ['icon' => 'arrow']) <span></span></a>
                    </div>
                    <div class="survey-actions">
                        <button class="btn btn-line" type="button" data-back>@include('pages.button-icon', ['icon' => 'back']) {{ $copy('survey.edit') }}</button>
                        <button class="btn btn-line" type="button" id="survey-reset">@include('pages.button-icon', ['icon' => 'repeat']) {{ $copy('survey.again') }}</button>
                    </div>
                </div>
            </div>
        </div>
        <div id="doctor">
            <strong>{{ $copy('survey.doctor') }}</strong>
            {{ $copy('survey.urgent') }}
        </div>
    </div>
</section>
<script type="application/json" id="survey-data">@json($surveyCategories)</script>
@endsection
