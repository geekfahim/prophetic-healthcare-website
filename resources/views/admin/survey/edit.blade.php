@extends('admin.layout')
@section('title', __('survey-editor.title'))
@section('content')
<div class="container-lg py-4 py-md-5">
    <a class="d-inline-block mb-3" href="{{ route('admin.survey.index') }}"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>{{ __('survey-editor.title') }}</a>
    <div class="d-flex gap-3 flex-wrap align-items-start justify-content-between mb-3">
        <div>
            <h1 class="h3 mb-2">{{ \App\Services\SurveyDefinition::text($definition['title'], app()->getLocale()) }}</h1>
            <p class="text-body-secondary mb-0">{{ __('survey-editor.intro') }}</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            @foreach (['bn' => 'বাংলা', 'en' => 'English'] as $code => $name)
                <a class="btn btn-outline-primary btn-sm" href="{{ route('admin.survey.preview', ['survey' => $survey, 'language' => $code]) }}" target="_blank" rel="noopener">
                    <i class="bi bi-box-arrow-up-right me-1" aria-hidden="true"></i>{{ __('cms.preview') }} · {{ $name }}
                </a>
            @endforeach
        </div>
    </div>
    @if (session('status'))<p class="alert alert-success" role="status">{{ session('status') }}</p>@endif
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            {{ __('survey-editor.invalid') }}
            <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form id="survey-editor" action="{{ route('admin.survey.update', $survey) }}" method="post" novalidate>
        @csrf
        @method('PUT')
        <input type="hidden" name="revision" value="{{ old('revision', $revision) }}">
        <input type="hidden" name="definition">
        <div class="bg-white border rounded-3 p-3 mb-4">
            <div class="row g-2" data-survey-title>
                @include('admin.survey.localized-fields', ['label' => 'survey-editor.survey_name', 'limit' => 100, 'multiline' => false])
            </div>
            <label class="form-check form-switch mt-3">
                <input type="checkbox" class="form-check-input" data-guardian> {{ __('survey-editor.guardian') }}
            </label>
        </div>
        <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
            <h2 class="h5 mb-0">{{ __('survey-editor.questions') }}</h2>
            <button type="button" class="btn btn-outline-primary btn-sm" data-action="add-question"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>{{ __('survey-editor.add_question') }}</button>
        </div>
        <div data-questions class="mb-4"></div>
        <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
            <h2 class="h5 mb-0">{{ __('survey-editor.ranges') }}</h2>
            <button type="button" class="btn btn-outline-primary btn-sm" data-action="add-range"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>{{ __('survey-editor.add_range') }}</button>
        </div>
        <p class="small text-body-secondary">{{ __('survey-editor.range_hint') }}</p>
        <div data-ranges></div>
        <div class="sticky-bottom bg-white border rounded-3 p-3 d-flex flex-wrap gap-2 align-items-center shadow-sm mt-3">
            <span class="small text-body-secondary flex-grow-1" data-editor-status role="status"></span>
            <button type="submit" name="action" value="draft" class="btn btn-outline-primary"><i class="bi bi-floppy me-1" aria-hidden="true"></i>{{ __('cms.save_draft') }}</button>
            <button type="submit" name="action" value="publish" class="btn btn-primary"><i class="bi bi-check2-circle me-1" aria-hidden="true"></i>{{ __('cms.publish') }}</button>
        </div>
    </form>

    <template id="survey-question-template">
        <details class="bg-white border rounded-3 p-3 mb-2" data-question>
            <summary><span class="badge text-bg-light me-2" data-question-number></span><span data-row-title>{{ __('survey-editor.new_question') }}</span></summary>
            <div class="row g-2 mt-2" data-question-text>
                @include('admin.survey.localized-fields', ['label' => 'survey-editor.question', 'limit' => 350, 'multiline' => true])
            </div>
            <div class="row g-2 my-3">
                <label class="col-sm-4">
                    <span class="form-label">{{ __('survey-editor.weight') }} · {{ app()->isLocale('bn') ? '১–১০০' : '1–100' }}</span>
                    <input type="number" min="1" max="100" step="1" required class="form-control" data-weight>
                </label>
                <label class="col-sm-8">
                    <span class="form-label">{{ __('survey-editor.guidance') }}</span>
                    <select class="form-select" data-guidance>
                        <option value="">{{ __('survey-editor.no_guidance') }}</option>
                        @foreach (\App\Services\SurveyDefinition::GUIDANCE as $key)
                            <option value="{{ $key }}">{{ __('survey-editor.guide_'.$key) }}</option>
                        @endforeach
                    </select>
                </label>
            </div>
            <div class="d-flex flex-wrap gap-2">@include('admin.survey.row-actions')</div>
        </details>
    </template>

    <template id="survey-range-template">
        <details class="bg-white border rounded-3 p-3 mb-2" data-range>
            <summary><span data-row-title>{{ __('survey-editor.range') }}</span></summary>
            <div class="row g-2 my-3">
                @foreach (['min' => 'minimum', 'max' => 'maximum'] as $field => $label)
                    <label class="col-4">
                        <span class="form-label">{{ __('survey-editor.'.$label) }}</span>
                        <input type="number" min="0" max="100" step="0.01" required class="form-control" data-range-value="{{ $field }}">
                    </label>
                @endforeach
                <label class="col-4">
                    <span class="form-label">{{ __('survey-editor.color') }}</span>
                    <input type="color" class="form-control form-control-color" data-range-value="color">
                </label>
            </div>
            @foreach (['title' => ['result_title', 120], 'description' => ['description', 2000], 'recommendation' => ['recommendation', 2000], 'cta_text' => ['cta_text', 120]] as $field => [$label, $limit])
                <div class="row g-2 mb-3" data-range-text="{{ $field }}">
                    @include('admin.survey.localized-fields', ['label' => 'survey-editor.'.$label, 'limit' => $limit, 'multiline' => $limit > 120])
                </div>
            @endforeach
            <label class="d-block mb-3">
                <span class="form-label">{{ __('survey-editor.cta_url') }}</span>
                <input type="text" inputmode="url" dir="ltr" maxlength="2048" class="form-control" data-range-value="cta_url">
            </label>
            <button type="button" class="btn btn-outline-danger btn-sm" data-action="remove" aria-label="{{ __('cms.remove') }}"><i class="bi bi-trash" aria-hidden="true"></i></button>
        </details>
    </template>

    @php
        $oldPayload = old('definition');
        $oldDefinition = is_string($oldPayload) ? json_decode($oldPayload, true) : null;
        $editorData = [
            'definition' => is_array($oldDefinition) ? $oldDefinition : $definition,
            'labels' => [
                'question' => __('survey-editor.new_question'),
                'range' => __('survey-editor.range'),
                'dirty' => __('survey-editor.unsaved'),
                'remove' => __('survey-editor.remove_confirm'),
                'required' => __('survey-editor.required'),
            ],
        ];
    @endphp
    <script type="application/json" id="survey-editor-data">@json($editorData)</script>
    <script defer src="{{ asset('admin-panel/survey-editor.js') }}?v={{ filemtime(public_path('admin-panel/survey-editor.js')) }}"></script>
</div>
@endsection
