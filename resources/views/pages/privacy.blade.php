@extends('layouts.frontend')

@section('content')
@include('pages.page-hero', ['title' => __('nav.'.$page), 'description' => __('meta.'.$page)])
<section class="wrap page-content">
    <p>{{ $copy('privacy.language') }}</p>
    <p>{{ $copy('privacy.form') }}</p>
    <p>{{ $copy('privacy.survey') }}</p>
</section>
@endsection
