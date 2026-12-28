@extends('admin.layout')
@section('title', __('admin.login'))
@section('content')
<div class="admin-login d-flex align-items-center justify-content-center p-3">
    <div class="login-panel bg-white shadow-sm rounded-4 p-4 p-sm-5">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <img src="{{ asset('frontend/assets/logo.png') }}" width="155" alt="{{ config('prophetic.name') }}">
            @include('admin.language')
        </div>
        <h1 class="h3 mb-4">{{ __('admin.login') }}</h1>
        @if (session('status'))
            <div class="alert alert-success" role="status">{{ session('status') }}</div>
        @endif
        <form method="POST" action="{{ route('admin.authenticate') }}">
            @csrf
            @foreach (['email' => 'username', 'password' => 'current-password'] as $field => $autocomplete)
                <div class="mb-3">
                    <label class="form-label" for="{{ $field }}">{{ __('admin.'.$field) }}</label>
                    <input class="form-control @error($field) is-invalid @enderror"
                           type="{{ $field }}" id="{{ $field }}" name="{{ $field }}" required
                           autocomplete="{{ $autocomplete }}" maxlength="255"
                           @if ($field === 'email') value="{{ old('email', $email) }}" @endif
                           @error($field) aria-invalid="true" aria-describedby="{{ $field }}-error" @enderror>
                    @error($field)
                        <div class="invalid-feedback" role="alert" id="{{ $field }}-error">{{ $message }}</div>
                    @enderror
                </div>
            @endforeach
            <button class="btn btn-primary w-100 py-2 mt-2">{{ __('admin.submit') }}</button>
        </form>
        <a class="d-inline-block mt-4" href="{{ route('home', app()->getLocale()) }}">← {{ __('admin.view') }}</a>
    </div>
</div>
@endsection
