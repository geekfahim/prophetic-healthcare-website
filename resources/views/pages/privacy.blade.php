@extends('layouts.frontend')

@section('content')
@include('pages.page-hero', ['title' => $copy('nav.'.$page), 'description' => $copy('meta.'.$page)])
<section @include('pages.cms-style', ['slot' => 'content']) class="wrap page-content">
    <p>{{ $copy('privacy.language') }}</p>
    <p>{{ $copy('privacy.form') }}</p>
    <p>{{ $copy('privacy.survey') }}</p>
</section>
@endsection
