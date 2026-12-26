@extends('layouts.frontend')

@section('content')
@include('pages.page-hero', ['title' => __('nav.'.$page), 'description' => __('meta.'.$page)])
<section class="wrap page-content">
    @include('pages.blog-guides', ['heading' => 'h2'])
    @if ($blogPosts?->hasPages())
        <nav class="blog-pagination" aria-label="{{ __('blog.pagination') }}">
            @if ($blogPosts->previousPageUrl())
                <a class="btn btn-line" rel="prev" href="{{ $blogPosts->previousPageUrl() }}">{{ __('blog.previous') }}</a>
            @endif
            <span>{{ __('blog.page_of', ['page' => $blogPosts->currentPage(), 'total' => $blogPosts->lastPage()]) }}</span>
            @if ($blogPosts->nextPageUrl())
                <a class="btn btn-line" rel="next" href="{{ $blogPosts->nextPageUrl() }}">{{ __('blog.next') }}</a>
            @endif
        </nav>
    @endif
</section>
@endsection
