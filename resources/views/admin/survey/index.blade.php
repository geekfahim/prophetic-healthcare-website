@extends('admin.layout')
@section('title', __('survey-editor.title'))
@section('content')
<div class="container-xl py-4 py-md-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <h1 class="h3 mb-0">{{ __('survey-editor.title') }}</h1>
        <a class="btn btn-outline-primary" href="{{ route('admin.survey.leads') }}"><i class="bi bi-telephone me-1" aria-hidden="true"></i>{{ __('survey-editor.leads') }}</a>
    </div>
    @if ($surveys === null)
        <p class="alert alert-warning">{{ __('settings.pending') }}</p>
    @else
        @if (session('status'))<p class="alert alert-success" role="status">{{ session('status') }}</p>@endif
        @if ($errors->any())
            <ul class="alert alert-danger ps-4" role="alert">
                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        @endif
        <div class="row g-4 align-items-start">
            <div class="col-lg-8">
                <div class="list-group">
                    @forelse ($surveys as $survey)
                        <div class="list-group-item px-3 py-3">
                            <div class="d-flex flex-wrap gap-2 justify-content-between align-items-start mb-2">
                                <h2 class="h6 mb-0 text-break">{{ \App\Services\SurveyDefinition::text($survey->draft['title'], app()->getLocale()) }}</h2>
                                <span @class(['badge', 'text-bg-success' => $survey->enabled, 'text-bg-secondary' => ! $survey->enabled])>
                                    {{ __($survey->current_publication_id ? ($survey->enabled ? 'survey-editor.published' : 'survey-editor.disabled') : 'survey-editor.unpublished') }}
                                </span>
                            </div>
                            <div class="d-flex flex-wrap gap-2 align-items-center">
                                <a class="btn btn-outline-primary btn-sm" href="{{ route('admin.survey.edit', $survey) }}"><i class="bi bi-pencil me-1" aria-hidden="true"></i>{{ __('survey-editor.edit') }}</a>
                                <a class="btn btn-outline-primary btn-sm" href="{{ route('admin.survey.analytics', $survey) }}"><i class="bi bi-bar-chart me-1" aria-hidden="true"></i>{{ __('survey-editor.analytics') }}</a>
                                <form method="post" action="{{ route('admin.survey.duplicate', $survey) }}">
                                    @csrf
                                    <button class="btn btn-outline-secondary btn-sm" aria-label="{{ __('cms.duplicate') }}" title="{{ __('cms.duplicate') }}"><i class="bi bi-copy" aria-hidden="true"></i></button>
                                </form>
                                <form method="post" action="{{ route('admin.survey.move', $survey) }}" class="d-flex gap-1">
                                    @csrf
                                    <button class="btn btn-outline-secondary btn-sm" name="direction" value="up" @disabled($loop->first) aria-label="{{ __('cms.up') }}"><i class="bi bi-arrow-up" aria-hidden="true"></i></button>
                                    <button class="btn btn-outline-secondary btn-sm" name="direction" value="down" @disabled($loop->last) aria-label="{{ __('cms.down') }}"><i class="bi bi-arrow-down" aria-hidden="true"></i></button>
                                </form>
                                @if ($survey->current_publication_id)
                                    <form method="post" action="{{ route('admin.survey.visibility', $survey) }}">
                                        @csrf
                                        <button class="btn btn-outline-secondary btn-sm" name="enabled" value="{{ $survey->enabled ? 0 : 1 }}">
                                            <i @class(['bi me-1', 'bi-eye-slash' => $survey->enabled, 'bi-eye' => ! $survey->enabled]) aria-hidden="true"></i>
                                            {{ __($survey->enabled ? 'survey-editor.disable' : 'survey-editor.enable') }}
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="list-group-item mb-0">{{ __('survey-editor.empty') }}</p>
                    @endforelse
                </div>
            </div>
            <div class="col-lg-4">
                <form method="post" action="{{ route('admin.survey.store') }}" class="bg-white border rounded-3 p-3 p-md-4">
                    @csrf
                    <h2 class="h5">{{ __('survey-editor.add') }}</h2>
                    @foreach (['bn' => 'বাংলা', 'en' => 'English'] as $language => $label)
                        <label class="d-block mb-3">
                            <span class="form-label">{{ __('survey-editor.survey_name') }} · {{ $label }}</span>
                            <input class="form-control" name="title[{{ $language }}]" value="{{ old('title.'.$language) }}" maxlength="100" @required($language === 'bn')>
                        </label>
                    @endforeach
                    <button class="btn btn-primary"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>{{ __('survey-editor.add') }}</button>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection
