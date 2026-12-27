@extends('layouts.frontend')

@section('content')
@include('pages.page-hero', ['title' => $copy('nav.'.$page), 'description' => $copy('meta.'.$page)])
<section @include('pages.cms-style', ['slot' => 'content']) class="wrap page-content">
    <div class="grid g2">
        @foreach ($branches as $slug => $branch)
            <article class="card" id="{{ $slug }}">
                <h2 class="contact-icon">@include('pages.location-icon') {{ $copy('nav.'.$slug) }}</h2>
                @include('pages.branch-address')
                @isset($branch['hours'])
                    <p>{{ $branch['hours'][$locale] }}</p>
                @endisset
                <p><a class="contact-icon" href="tel:{{ $phone }}">@include('pages.phone-icon') {{ $displayPhone }}</a> · <a href="{{ $whatsapp }}">{{ $copy('ui.wa') }}</a></p>
                <a class="btn btn-primary" href="{{ route('contact', ['branch' => $slug]) }}#bookForm">@include('pages.button-icon', ['icon' => 'calendar']) {{ $copy('ui.book') }}</a>
            </article>
        @endforeach
    </div>
</section>
@endsection
