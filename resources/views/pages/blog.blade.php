@extends('layouts.frontend')

@section('content')
@include('pages.page-hero', ['title' => $copy('nav.'.$page), 'description' => $copy('meta.'.$page)])
<section @include('pages.cms-style', ['slot' => 'content']) class="wrap page-content">
    @include('pages.blog-guides', ['heading' => 'h2'])
    @if ($blogPosts?->hasPages())
        <nav class="blog-pagination" aria-label="{{ $copy('blog.pagination') }}">
            @if ($blogPosts->previousPageUrl())
                <a class="btn btn-line" rel="prev" href="{{ $blogPosts->previousPageUrl() }}">{{ $copy('blog.previous') }}</a>
            @endif
            <span>{{ $copy('blog.page_of', ['page' => $blogPosts->currentPage(), 'total' => $blogPosts->lastPage()]) }}</span>
            @if ($blogPosts->nextPageUrl())
                <a class="btn btn-line" rel="next" href="{{ $blogPosts->nextPageUrl() }}">{{ $copy('blog.next') }}</a>
            @endif
        </nav>
    @endif
</section>
@endsection
