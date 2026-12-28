@extends('admin.layout')
@section('title', $user->exists ? __('admin-users.edit') : __('admin-users.add'))
@section('content')
<div class="container-lg py-4 py-md-5">
    <a href="{{ route('admin.users.index') }}">← {{ __('admin.users') }}</a>
    <h1 class="my-3">{{ $user->exists ? __('admin-users.edit_account', ['name' => $user->name]) : __('admin-users.add') }}</h1>
    @include('admin.users.feedback')
    <div class="row g-4 align-items-start">
        <div class="col-lg-6">
            <form class="bg-white border rounded-3 p-4" method="post"
                  action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}">
                @csrf
                @if ($user->exists) @method('PUT') @endif
                <label class="d-block mb-3">
                    <span class="form-label">{{ __('admin-users.name') }}</span>
                    <input class="form-control" name="name" autocomplete="name" maxlength="120" value="{{ old('name', $user->name) }}" required>
                </label>
                <label class="d-block mb-3">
                    <span class="form-label">{{ __('admin.email') }}</span>
                    <input class="form-control" name="email" type="email" autocomplete="username" maxlength="255" value="{{ old('email', $user->email) }}" required>
                </label>
                @unless ($user->exists)
                    @include('admin.users.password-fields')
                @endunless
                <button class="btn btn-primary">{{ $user->exists ? __('admin-users.save_details') : __('admin-users.add') }}</button>
            </form>
        </div>
        @if ($user->exists)
            <div class="col-lg-6">
                @if ($user->is(auth('admin')->user()))
                    <a class="btn btn-outline-primary" href="{{ route('admin.password.edit') }}"><i class="bi bi-key me-1" aria-hidden="true"></i>{{ __('admin-users.change_password') }}</a>
                @else
                    <form class="bg-white border rounded-3 p-4" method="post" action="{{ route('admin.users.password', $user) }}">
                        @csrf
                        @method('PUT')
                        <h2 class="h5 mb-3">{{ __('admin-users.reset_password') }}</h2>
                        @include('admin.users.password-fields', ['confirmCurrent' => true])
                        <button class="btn btn-primary">{{ __('admin-users.reset_password') }}</button>
                    </form>
                    <details class="border rounded-3 p-3 mt-3">
                        <summary class="text-danger fw-semibold">{{ __('admin-users.remove') }}</summary>
                        <form class="mt-3" method="post" action="{{ route('admin.users.destroy', $user) }}">
                            @csrf
                            @method('DELETE')
                            <p>{{ __('admin-users.remove_notice', ['name' => $user->name]) }}</p>
                            <label class="d-block mb-3">
                                <span class="form-label">{{ __('admin-users.current_password') }}</span>
                                <input class="form-control" name="current_password" type="password" autocomplete="current-password" required>
                            </label>
                            <button class="btn btn-danger">{{ __('admin-users.remove') }}</button>
                        </form>
                    </details>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection
