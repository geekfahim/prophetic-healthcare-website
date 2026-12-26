@extends('admin.layout')
@section('title', __('survey-editor.leads'))

@if ($ready)
    @push('head')
        @vite('resources/admin/survey-leads.js', 'build/admin')
    @endpush
@endif

@section('content')
<div class="container-xl py-4 py-md-5">
    <a class="d-inline-block mb-3" href="{{ route('admin.survey.index') }}"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>{{ __('survey-editor.title') }}</a>
    <h1 class="h3">{{ __('survey-editor.leads') }}</h1>
    <p class="text-body-secondary mb-4">{{ __('survey-editor.leads_intro') }}</p>
    @if (! $ready)
        <p class="alert alert-warning" role="status">{{ __('settings.pending') }}</p>
    @else
        <div class="bg-white border rounded-3 p-3">
            <p id="survey-leads-error" class="alert alert-danger" role="alert" hidden>{{ __('survey-editor.leads_error') }}</p>
            <div class="table-responsive">
                <table id="survey-leads" class="table table-hover align-middle w-100"
                       data-url="{{ route('admin.survey.leads.data') }}" data-csrf="{{ csrf_token() }}">
                    <thead>
                        <tr>
                            <th scope="col">{{ __('survey.name') }}</th>
                            <th scope="col">{{ __('survey.phone') }}</th>
                            <th scope="col">{{ __('survey-editor.category') }}</th>
                            <th scope="col">{{ __('survey-editor.started_at') }}</th>
                            <th scope="col">{{ __('survey-editor.status') }}</th>
                            <th scope="col">{{ __('survey-editor.assessment') }}</th>
                            <th scope="col">{{ __('survey-editor.result_title') }}</th>
                            <th scope="col">{{ __('survey-editor.completed_at') }}</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
        @php
            $tableLabels = [
                'search' => __('survey-editor.leads_search'),
                'lengthMenu' => __('survey-editor.leads_page_size'),
                'info' => __('survey-editor.leads_page_info'),
                'infoEmpty' => __('survey-editor.leads_empty'),
                'infoFiltered' => __('survey-editor.leads_filtered'),
                'emptyTable' => __('survey-editor.leads_empty'),
                'zeroRecords' => __('survey-editor.leads_no_match'),
                'processing' => __('survey-editor.leads_loading'),
                'finished' => __('survey-editor.lead_completed'),
                'pending' => __('survey-editor.lead_pending'),
                'first' => __('survey-editor.page_first'),
                'last' => __('survey-editor.page_last'),
                'next' => __('survey.next'),
                'previous' => __('survey.back'),
                'call' => __('survey-editor.call'),
            ];
        @endphp
        <script type="application/json" id="survey-lead-labels">@json($tableLabels)</script>
    @endif
</div>
@endsection
