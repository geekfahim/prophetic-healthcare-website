@extends('layouts.frontend')

@section('content')
@include('pages.page-hero', ['title' => __('nav.'.$page), 'description' => __('meta.'.$page)])
<section class="wrap page-content">
    <p>{{ config('prophetic.disclaimer.'.$locale) }}</p>
    <p>{{ config('prophetic.therapy_notice.'.$locale) }}</p>
</section>
@endsection
