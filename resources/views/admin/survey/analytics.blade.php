@extends('admin.layout')
@section('title', __('survey-editor.analytics'))
@section('content')
<div class="container-xl py-4 py-md-5">
    <a class="d-inline-block mb-3" href="{{ route('admin.survey.index') }}"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>{{ __('survey-editor.title') }}</a>
    <h1 class="h3">{{ __('survey-editor.analytics') }} · {{ \App\Services\SurveyDefinition::text($survey->draft['title'], app()->getLocale()) }}</h1>
    <p class="text-body-secondary">{{ __('survey-editor.analytics_note') }}</p>
    @if ($version)
        <form class="d-flex flex-wrap align-items-center gap-2 mb-4" method="get">
            <label for="survey-version">{{ __('survey-editor.version') }}</label>
            <select class="form-select w-auto" name="version" id="survey-version">
                @foreach ($versions as $option)
                    <option value="{{ $option->version }}" @selected($option->is($version))>{{ $option->version }} · {{ $option->created_at->toDateString() }}</option>
                @endforeach
            </select>
            <button class="btn btn-outline-primary">{{ __('survey-editor.show') }}</button>
        </form>
        <dl class="row g-3 mb-4">
            @foreach (['started' => $started, 'completed' => $completed, 'completion' => $completion === null ? '—' : $completion.'%'] as $key => $value)
                <div class="col-sm-4"><div class="bg-white border rounded-3 p-3 h-100">
                    <dt>{{ __('survey-editor.'.$key) }}</dt><dd class="h4 mt-1 mb-0">{{ $value }}</dd>
                </div></div>
            @endforeach
        </dl>
        <div class="bg-white border rounded-3 p-3 mb-4">
            <h2 class="h5">{{ __('survey-editor.distribution') }}</h2>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th scope="col">{{ __('survey-editor.result_title') }}</th><th scope="col">{{ __('survey-editor.ranges') }}</th><th scope="col">{{ __('survey-editor.completed') }}</th></tr></thead>
                    <tbody>
                    @foreach ($version->definition['ranges'] as $range)
                        <tr>
                            <th scope="row">{{ \App\Services\SurveyDefinition::text($range['title'], app()->getLocale()) }}</th>
                            <td>{{ $range['min'] }}–{{ $range['max'] }}%</td>
                            <td>{{ $metrics->get('range:'.$range['id'], 0) }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="bg-white border rounded-3 p-3">
            <h2 class="h5">{{ __('survey-editor.question_stats') }}</h2>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th scope="col">{{ __('survey-editor.question') }}</th><th scope="col">{{ __('survey-editor.weight') }}</th><th scope="col">{{ __('survey.yes') }}</th><th scope="col">{{ __('survey.no') }}</th></tr></thead>
                    <tbody>
                    @foreach ($version->definition['questions'] as $question)
                        <tr>
                            <th scope="row">{{ \App\Services\SurveyDefinition::text($question['text'], app()->getLocale()) }}</th>
                            <td>{{ $question['weight'] }}</td>
                            <td>{{ $metrics->get('question:'.$question['id'].':yes', 0) }}</td>
                            <td>{{ $metrics->get('question:'.$question['id'].':no', 0) }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <p class="alert alert-info">{{ __('survey-editor.analytics_empty') }}</p>
    @endif
</div>
@endsection
