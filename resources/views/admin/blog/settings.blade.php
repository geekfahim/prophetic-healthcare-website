@extends('admin.layout')
@section('title', __('blog.default_image'))

@section('content')
<div class="container-md py-4 py-md-5">
    <a class="d-inline-block mb-3" href="{{ route('admin.blog.index') }}"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>{{ __('admin.blog') }}</a>
    <h1 class="mb-2">{{ __('blog.default_image') }}</h1>
    <p class="text-body-secondary mb-4">{{ __('blog.default_hint') }}</p>
    @if (session('status'))<p class="alert alert-success" role="status">{{ session('status') }}</p>@endif
    @foreach ($errors->all() as $error)<p class="alert alert-danger" role="alert">{{ $error }}</p>@endforeach
    <form method="post" enctype="multipart/form-data" action="{{ route('admin.blog.settings.update') }}" class="bg-white border rounded-3 p-3 p-md-4 col-lg-7">
        @csrf
        @method('PUT')
        @include('admin.blog.image-field', ['canRemove' => (bool) $defaultImage])
        <button class="btn btn-primary mt-3">{{ __('blog.save') }}</button>
    </form>
</div>
<script defer src="{{ asset('admin-panel/blog.js') }}?v={{ filemtime(public_path('admin-panel/blog.js')) }}"></script>
@endsection
