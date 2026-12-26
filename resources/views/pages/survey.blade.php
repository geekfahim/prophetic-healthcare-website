@extends('layouts.frontend')

@push('head')
    <link rel="stylesheet" href="{{ asset('frontend/css/survey.css') }}?v={{ filemtime(public_path('frontend/css/survey.css')) }}">
    <script defer src="{{ asset('frontend/js/survey.js') }}?v={{ filemtime(public_path('frontend/js/survey.js')) }}"></script>
@endpush

@section('content')
<section class="survey">
    <div class="wrap">
        <div class="survey-layout">
            <aside>
                <a href="{{ route('ruqyah') }}">← {{ __('nav.ruqyah') }}</a>
                <h1>{{ __('nav.survey') }}</h1>
                <p>{{ __('meta.survey') }}</p>
                <p class="survey-note">{{ config('prophetic.signs_notice.'.$locale) }} {{ __('survey.notice') }}</p>
            </aside>
            <div class="survey-panel" id="survey-panel" tabindex="-1" data-csrf="{{ csrf_token() }}"
                 data-error-text="{{ __('survey-editor.failure') }}" data-stale-text="{{ __('survey-editor.changed') }}">
                <noscript>{{ __('survey.js') }}</noscript>
                <div data-step="topics">
                    <h2>{{ __('survey.choose') }}</h2>
                    <div class="survey-topics">
                        @forelse ($surveyCategories as $topic)
                            <button type="button" data-topic="{{ $loop->index }}">
                                <span class="survey-topic-icon" aria-hidden="true">@include('pages.button-icon', ['icon' => $topic['guardian'] ? 'chat' : 'list'])</span>
                                <b>{{ $topic['title'] }}</b>
                                <span class="survey-topic-arrow" aria-hidden="true">@include('pages.button-icon', ['icon' => 'arrow'])</span>
                            </button>
                        @empty
                            <p>{{ __('survey-editor.empty') }}</p>
                        @endforelse
                    </div>
                </div>
                <div id="survey-topic" hidden></div>
                <p id="survey-error" role="alert" hidden></p>
                <form data-step="profile" hidden autocomplete="off" method="post">
                    <h2 data-adult>{{ __('survey.begin') }}</h2>
                    <div data-child hidden>
                        <h2>{{ __('survey.guardian') }}</h2>
                        <p>{{ __('survey.adult') }}</p>
                    </div>
                    @if ($cmsPreview)
                        <p>{{ __('survey-editor.preview_anonymous') }}</p>
                    @else
                        <p>{{ __('survey-editor.contact_notice') }} <a href="{{ route('privacy') }}">{{ __('nav.privacy') }}</a></p>
                        <fieldset class="survey-contact" data-contact-fields>
                            <div class="fld">
                                <label for="survey-name">{{ __('survey.name') }}</label>
                                <input id="survey-name" name="name" maxlength="120" autocomplete="name" required>
                            </div>
                            <div class="fld">
                                <label for="survey-phone">{{ __('survey.phone') }}</label>
                                <input id="survey-phone" name="phone" type="tel" maxlength="40" autocomplete="tel" required>
                            </div>
                            <label class="survey-consent"><input type="checkbox" name="consent" value="1" required> {{ __('survey-editor.contact_consent') }}</label>
                        </fieldset>
                    @endif
                    <div class="survey-actions">
                        <button class="btn btn-line" type="button" data-back>@include('pages.button-icon', ['icon' => 'back']) {{ __('survey.back') }}</button>
                        <button class="btn btn-primary" type="submit">@include('pages.button-icon', ['icon' => 'arrow']) {{ __('survey.begin') }}</button>
                    </div>
                </form>
                <form data-step="questions" hidden method="post" autocomplete="off">
                    <div class="survey-count">{{ __('survey.progress') }} <span id="question-count"></span></div>
                    <progress max="1" value="0" aria-label="{{ __('survey.progress') }}"></progress>
                    <p>{{ __('survey.period') }}</p>
                    <fieldset>
                        <legend aria-live="polite"></legend>
                        <div data-survey-choices></div>
                    </fieldset>
                    <div class="survey-actions">
                        <button class="btn btn-line" type="button" data-back>@include('pages.button-icon', ['icon' => 'back']) {{ __('survey.back') }}</button>
                        <button class="btn btn-primary" type="submit" disabled>@include('pages.button-icon', ['icon' => 'arrow'])
                            <span data-next>{{ __('survey.next') }}</span>
                            <span data-finish hidden>{{ __('survey.finish') }}</span>
                        </button>
                    </div>
                </form>
                <div data-step="results" hidden>
                    <h2>{{ __('survey-editor.assessment') }}</h2>
                    <p class="survey-disclaimer">{{ config('prophetic.signs_notice.'.$locale) }} {{ __('survey.notice') }}</p>
                    <div class="survey-totals">
                        <div><strong data-percentage></strong><span data-points></span> {{ __('survey-editor.scored_points') }}</div>
                        @foreach (['yes','no'] as $choice)
                            <div><strong data-count="{{ $choice }}"></strong>{{ __('survey.'.$choice) }}</div>
                        @endforeach
                    </div>
                    <div class="survey-range" data-result-range>
                        <h3 data-result-title></h3>
                        <p data-result-description></p>
                        <p data-result-recommendation></p>
                    </div>
                    <ul data-result-tips hidden></ul>
                    <details><summary>{{ __('survey.review') }}</summary><ol></ol></details>
                    <div class="survey-actions">
                        <a href="#doctor">{{ __('survey.doctor') }}</a>
                        <a class="btn btn-primary" data-result-cta hidden>@include('pages.button-icon', ['icon' => 'arrow']) <span></span></a>
                    </div>
                    <div class="survey-actions">
                        <button class="btn btn-line" type="button" data-back>@include('pages.button-icon', ['icon' => 'back']) {{ __('survey.edit') }}</button>
                        <button class="btn btn-line" type="button" id="survey-reset">@include('pages.button-icon', ['icon' => 'repeat']) {{ __('survey.again') }}</button>
                    </div>
                </div>
            </div>
        </div>
        <div id="doctor">
            <strong>{{ __('survey.doctor') }}</strong>
            {{ __('survey.urgent') }}
        </div>
    </div>
</section>
<script type="application/json" id="survey-data">@json($surveyCategories)</script>
@endsection
