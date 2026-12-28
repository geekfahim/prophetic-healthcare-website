@extends('admin.layout')
@section('title', __('admin-users.change_password'))
@section('content')
<div class="container-lg py-4 py-md-5">
    <div class="row">
        <div class="col-lg-6">
            <h1 class="mb-3">{{ __('admin-users.change_password') }}</h1>
            @include('admin.users.feedback')
            <form class="bg-white border rounded-3 p-4" method="post" action="{{ route('admin.password.update') }}">
                @csrf
                @method('PUT')
                @include('admin.users.password-fields', ['confirmCurrent' => true])
                <button class="btn btn-primary"><i class="bi bi-key me-1" aria-hidden="true"></i>{{ __('admin-users.change_password') }}</button>
            </form>
        </div>
    </div>
</div>
@endsection
