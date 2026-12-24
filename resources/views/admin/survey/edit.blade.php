@extends('admin.layout')
@section('title', __('survey-editor.title'))
@section('content')
<div class="container-lg py-4 py-md-5">
    <div class="d-flex gap-3 flex-wrap align-items-start justify-content-between mb-3">
        <div>
            <h1 class="h3 mb-2">{{ __('survey-editor.title') }}</h1>
            <p class="text-body-secondary mb-0">{{ __('survey-editor.intro') }}</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            @foreach (['bn' => 'বাংলা', 'en' => 'English'] as $code => $name)
                <a class="btn btn-outline-primary btn-sm" href="{{ route('admin.survey.preview', $code) }}" target="_blank" rel="noopener">
                    <i class="bi bi-box-arrow-up-right me-1" aria-hidden="true"></i>{{ __('cms.preview') }} · {{ $name }}
                </a>
            @endforeach
        </div>
    </div>
    @if (! $ready)
        <div class="alert alert-warning" role="alert">{{ __('settings.pending') }}</div>
    @else
        @if (session('status'))<div class="alert alert-success" role="status">{{ session('status') }}</div>@endif
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                {{ __('survey-editor.invalid') }}
                <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
        <form id="survey-editor" action="{{ route('admin.survey.update') }}" method="post">
            @csrf
            @method('PUT')
            <input type="hidden" name="revision" value="{{ old('revision', $revision) }}">
            <input type="hidden" name="definition">
            <details class="bg-white border rounded-3 p-3 mb-3">
                <summary class="fw-semibold"><i class="bi bi-list-check me-2" aria-hidden="true"></i>{{ __('survey-editor.shared_answers') }}</summary>
                <p class="small text-body-secondary my-2">{{ __('survey-editor.shared_hint') }}</p>
                <div data-shared-answers></div>
                <button type="button" class="btn btn-outline-primary btn-sm mt-2" data-action="add-answer"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>{{ __('survey-editor.add_answer') }}</button>
            </details>
            <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                <h2 class="h5 mb-0">{{ __('survey-editor.categories') }}</h2>
                <button type="button" class="btn btn-outline-primary btn-sm" data-action="add-category"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>{{ __('survey-editor.add_category') }}</button>
            </div>
            <div data-categories></div>
            <div class="sticky-bottom bg-white border rounded-3 p-3 d-flex flex-wrap gap-2 align-items-center shadow-sm mt-3">
                <span class="small text-body-secondary flex-grow-1" data-editor-status role="status"></span>
                <button type="submit" name="action" value="draft" class="btn btn-outline-primary"><i class="bi bi-floppy me-1" aria-hidden="true"></i>{{ __('cms.save_draft') }}</button>
                <button type="submit" name="action" value="publish" class="btn btn-primary"><i class="bi bi-check2-circle me-1" aria-hidden="true"></i>{{ __('cms.publish') }}</button>
            </div>
        </form>

        <template id="survey-category-template">
            <details class="bg-white border rounded-3 p-3 mb-3" data-category>
                <summary class="fw-semibold">
                    <i class="bi bi-folder2 me-2" aria-hidden="true"></i><span data-category-title>{{ __('survey-editor.new_category') }}</span>
                    <span class="badge text-bg-light ms-2" data-category-count></span>
                </summary>
                <div class="row g-2 mt-2">
                    @include('admin.survey.localized-fields', ['label' => 'survey-editor.category_name', 'limit' => 100, 'multiline' => false])
                </div>
                <div class="d-flex flex-wrap gap-3 my-3">
                    <label class="form-check form-switch"><input type="checkbox" class="form-check-input" data-visible> {{ __('survey-editor.visible') }}</label>
                    <label class="form-check form-switch"><input type="checkbox" class="form-check-input" data-guardian> {{ __('survey-editor.guardian') }}</label>
                </div>
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <button type="button" class="btn btn-outline-primary btn-sm" data-action="add-question"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>{{ __('survey-editor.add_question') }}</button>
                    @include('admin.survey.row-actions')
                </div>
                <div data-questions></div>
            </details>
        </template>

        <template id="survey-question-template">
            <details class="bg-body-tertiary border rounded-3 p-2 p-md-3 mb-2" data-question>
                <summary><span class="badge text-bg-light me-2" data-question-number></span><span data-question-title>{{ __('survey-editor.new_question') }}</span></summary>
                <div class="row g-2 mt-2">
                    @include('admin.survey.localized-fields', ['label' => 'survey-editor.question', 'limit' => 350, 'multiline' => true])
                </div>
                <label class="d-block mt-3">
                    <span class="form-label">{{ __('survey-editor.guidance') }}</span>
                    <select class="form-select" data-guidance>
                        @foreach (\App\Services\SurveyDefinition::GUIDANCE as $key)
                            <option value="{{ $key }}">{{ __('survey-editor.guide_'.$key) }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="form-check form-switch my-3"><input type="checkbox" class="form-check-input" data-custom-toggle> {{ __('survey-editor.custom_answers') }}</label>
                <div data-custom-panel hidden>
                    <div data-custom-answers></div>
                    <button type="button" class="btn btn-outline-primary btn-sm mb-2" data-action="add-answer"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>{{ __('survey-editor.add_answer') }}</button>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    @include('admin.survey.row-actions')
                </div>
            </details>
        </template>

        <template id="survey-answer-template">
            <div class="bg-white border rounded-3 p-2 my-2" data-answer>
                <div class="row g-2 align-items-end">
                    @include('admin.survey.localized-fields', ['label' => 'survey-editor.answer_label', 'limit' => 120, 'multiline' => false, 'column' => 'col-sm-4'])
                    <label class="col-sm-4">
                        <span class="form-label small">{{ __('survey-editor.answer_kind') }}</span>
                        <select class="form-select form-select-sm" data-kind>
                            @foreach (\App\Services\SurveyDefinition::RESPONSES as $key)
                                <option value="{{ $key }}">{{ __('survey.'.$key) }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>
                <div class="d-flex flex-wrap gap-2 mt-2">
                    @include('admin.survey.row-actions', ['duplicate' => false])
                </div>
            </div>
        </template>

        @php
            $oldPayload = old('definition');
            $oldDefinition = is_string($oldPayload) ? json_decode($oldPayload, true) : null;
            $editorDefinition = is_array($oldDefinition) ? $oldDefinition : $definition;
            $editorLabels = [
                'newCategory' => __('survey-editor.new_category'),
                'newQuestion' => __('survey-editor.new_question'),
                'dirty' => __('survey-editor.unsaved'),
                'remove' => __('survey-editor.remove_confirm'),
                'answerMinimum' => __('survey-editor.answer_min'),
                'required' => __('survey-editor.required'),
            ];
        @endphp
        <script type="application/json" id="survey-editor-data">@json(['definition' => $editorDefinition, 'labels' => $editorLabels])</script>
        <script defer src="{{ asset('admin/survey-editor.js') }}"></script>
    @endif
</div>
@endsection
