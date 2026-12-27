@php
    $snapshot = $post->published;
    $articleTitle = \App\Models\BlogPost::text($snapshot, 'title', $locale);
    $category = \App\Models\BlogPost::text($snapshot, 'category', $locale);
    $image = \App\Models\BlogPost::image($snapshot, $blogDefaultImage, $locale, verifyFile: true);
    $link = route('blog.post', ['slug' => $post->slug]);
    $archiveCard = ($heading ?? 'h3') === 'h2';
@endphp
<article class="scard">
    @if ($archiveCard)
        <div class="im"><img src="{{ $image['url'] }}" alt="{{ $image['alt'] }}" width="760" height="504" loading="lazy" decoding="async"></div>
    @else
        <a class="im" href="{{ $link }}" aria-label="{{ $articleTitle }}">
            <img src="{{ $image['url'] }}" alt="{{ $image['alt'] }}" width="760" height="504" loading="lazy" decoding="async">
        </a>
    @endif
    <div class="bd">
        @if ($archiveCard)
            <h2>{{ $articleTitle }}</h2>
        @else
            <div class="blog-meta">
                @if ($category)<span>{{ $category }}</span>@endif
                <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->locale($locale)->isoFormat('LL') }}</time>
            </div>
            <h3><a href="{{ $link }}">{{ $articleTitle }}</a></h3>
        @endif
        <p>{{ \App\Models\BlogPost::text($snapshot, 'excerpt', $locale) }}</p>
        <a class="more" href="{{ $link }}" aria-label="{{ $copy('blog.read_title', ['title' => $articleTitle]) }}">{{ $copy($archiveCard ? 'home.view_details' : 'blog.read') }} @include('pages.button-icon', ['icon' => 'arrow'])</a>
    </div>
</article>
