@extends('layouts.frontend')

@section('content')
@include('pages.page-hero', ['title' => $copy('nav.'.$page), 'description' => $copy('meta.'.$page)])
<section @include('pages.cms-style', ['slot' => 'content']) class="wrap page-content">
    <p>{{ $copy('terms.booking') }}</p>
    <p>{{ $copy('prophetic.disclaimer') }}</p>
</section>
@endsection
