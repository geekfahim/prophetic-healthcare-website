<div class="grid g3">
    @forelse ($blogPosts ?? [] as $post)
        @include('pages.blog-card', ['post' => $post])
    @empty
        <p>{{ $copy('blog.empty') }}</p>
    @endforelse
</div>
