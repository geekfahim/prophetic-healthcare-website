@extends('admin.layout')
@section('title', __('seo.pages'))
@section('content')
<div class="container-xl py-4 py-md-5">
    <h1>{{ __('seo.pages') }}</h1>
    <p class="text-body-secondary">{{ __('seo.intro') }}</p>
    <div class="border bg-white rounded-3 p-3 mb-4">
        <p class="mb-2">{{ __('seo.automatic_summary') }}</p>
        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.search.edit') }}">{{ __('admin.global_seo') }}</a>
            <a class="btn btn-sm btn-outline-secondary" href="{{ route('search.sitemap') }}">{{ __('admin.sitemap') }}</a>
            <a class="btn btn-sm btn-outline-secondary" href="{{ route('search.robots') }}">robots.txt</a>
        </div>
    </div>
    <dl class="row g-0 bg-white border rounded-3 mb-4">
        @foreach (['total' => count($pages) * count(config('prophetic.locales')), 'edited' => $records->flatten()->count(), 'excluded' => $records->flatten()->where('indexable', false)->count()] as $key => $value)
            <div class="col-4 p-3">
                <dt class="small text-body-secondary">{{ __('seo.'.$key) }}</dt>
                <dd class="fs-3 mb-0">{{ $value }}</dd>
            </div>
        @endforeach
    </dl>
    <div id="pages" class="table-responsive border rounded-3">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th scope="col">{{ __('seo.page') }}</th><th scope="col" lang="bn">বাংলা</th><th scope="col" lang="en">English</th></tr>
            </thead>
            <tbody>
            @foreach ($pages as $page => $path)
                <tr>
                    <th scope="row" class="p-3">
                        {{ __('nav.'.$page) }}
                        <small class="d-block fw-normal text-body-secondary text-break">/{{ trim($path, '/') }}</small>
                    </th>
                    @foreach (config('prophetic.locales') as $language)
                        @php($record = $records[$page][$language] ?? null)
                        <td>
                            <a class="d-inline-flex align-items-center gap-2 py-2 {{ $record && !$record->indexable ? 'text-danger' : '' }}"
                               href="{{ route('admin.seo.edit', [$page, $language]) }}"
                               aria-label="{{ __('nav.'.$page).' · '.$language }}">
                                <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                {{ __('seo.'.(!$record ? 'default' : ($record->indexable ? 'custom' : 'excluded'))) }}
                            </a>
                        </td>
                    @endforeach
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
