@extends('admin.layout')
@section('title', __('admin.'.$section))
@section('content')
<div class="container-xl py-4 py-md-5">
    <div class="row justify-content-center">
        <div class="col-lg-9 col-xl-8">
            <h1>{{ __('admin.settings') }}</h1>
            <nav class="nav nav-pills gap-1 my-4" aria-label="{{ __('admin.settings') }}">
                @foreach (['general' => 'globe', 'contact' => 'telephone', 'social' => 'share'] as $key => $icon)
                    <a @class(['nav-link', 'active' => $section === $key])
                       href="{{ route('admin.settings.edit', $key) }}" @if($section === $key) aria-current="page" @endif>
                        <i class="bi bi-{{ $icon }} me-1" aria-hidden="true"></i>{{ __('admin.'.$key) }}
                    </a>
                @endforeach
            </nav>
            @if (session('status'))
                <div class="alert alert-success" role="status">{{ session('status') }}</div>
            @endif
            @if ($values === null)
                <div class="alert alert-warning" role="alert">{{ __('settings.pending') }}</div>
            @else
            <form action="{{ route('admin.settings.update', $section) }}" method="post" class="bg-white border rounded-3 p-3 p-md-4">
                @csrf
                @method('PUT')
                <h2 class="h4">{{ __('admin.'.$section) }}</h2>
                <p class="text-body-secondary mb-4">{{ __('settings.'.$section.'_hint') }}</p>
                @foreach ($values as $field => $value)
                    @php
                        $type = match ($field) {
                            'phone', 'whatsapp' => 'tel',
                            'email' => 'email',
                            'facebook', 'youtube', 'reviews' => 'url',
                            default => 'text',
                        };
                        $optional = in_array($field, ['facebook', 'youtube', 'email', 'whatsapp'], true);
                    @endphp
                    <div class="mb-4">
                        <label class="form-label fw-semibold" for="{{ $field }}">
                            {{ __('settings.'.$field) }}
                            @if ($optional)<span class="fw-normal text-body-secondary">({{ __('settings.optional') }})</span>@endif
                        </label>
                        <input type="{{ $type }}" name="{{ $field }}" id="{{ $field }}"
                               value="{{ old($field, $value) }}" @required(! $optional)
                               maxlength="{{ ['text' => 120, 'tel' => 16, 'email' => 254, 'url' => 500][$type] }}"
                               @class(['form-control', 'is-invalid' => $errors->has($field)])
                               @error($field) aria-invalid="true" aria-describedby="{{ $field }}-error" @enderror>
                        @error($field)
                            <div class="invalid-feedback" id="{{ $field }}-error">{{ $message }}</div>
                        @enderror
                    </div>
                @endforeach
                <button class="btn btn-primary" type="submit">
                    <i class="bi bi-check2 me-1" aria-hidden="true"></i>{{ __('settings.save') }}
                </button>
            </form>
            @endif
        </div>
    </div>
</div>
@endsection
