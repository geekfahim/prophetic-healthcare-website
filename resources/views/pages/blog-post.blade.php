@extends('layouts.frontend')

@section('content')
@php
    $heading = \App\Models\BlogPost::text($article, 'title', $locale);
    $category = \App\Models\BlogPost::text($article, 'category', $locale);
@endphp
<article class="blog-article">
    <header class="phero">
        @include('pages.hero-particles')
        <div class="wrap blog-article-intro">
            <div class="crumb"><a href="{{ route('blog') }}">{{ __('nav.blog') }}</a></div>
            <h1>{{ $heading }}</h1>
            <p>{{ \App\Models\BlogPost::text($article, 'excerpt', $locale) }}</p>
            <div class="blog-meta">
                @if ($category)<span>{{ $category }}</span>@endif
                @if ($blogPost->published_at)
                    <time datetime="{{ $blogPost->published_at->toDateString() }}">{{ $blogPost->published_at->locale($locale)->isoFormat('LL') }}</time>
                @endif
            </div>
        </div>
    </header>
    <div class="wrap blog-article-frame">
        <figure class="blog-article-photo">
            <img src="{{ $articleImage['url'] }}" alt="{{ $articleImage['alt'] }}" width="760" height="504" fetchpriority="high">
        </figure>
        <div class="blog-prose">
            {!! \App\Models\BlogPost::articleHtml($article, $locale) !!}
            @if (! empty($article['source_url']))
                <p class="blog-source"><a href="{{ $article['source_url'] }}" target="_blank" rel="noopener noreferrer">{{ __('blog.original') }} <span aria-hidden="true">↗</span></a></p>
            @endif
        </div>
    </div>
</article>
@endsection
