@extends('layouts.frontend')

@section('content')
@include('pages.page-hero', ['title' => __('nav.'.$page), 'description' => __('meta.'.$page)])
<section class="wrap page-content">
    <p>{{ $copy('terms.booking') }}</p>
    <p>{{ config('prophetic.disclaimer.'.$locale) }}</p>
</section>
@endsection
