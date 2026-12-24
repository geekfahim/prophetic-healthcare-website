@extends('layouts.frontend')

@section('content')
@include('pages.page-hero', ['title' => __('nav.'.$page), 'description' => __('meta.'.$page)])
<section class="wrap page-content">
    @include('pages.blog-guides', ['heading' => 'h2'])
</section>
@endsection
