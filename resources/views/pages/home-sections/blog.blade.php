<section class="blog-preview" aria-labelledby="blog-title">
  <div class="wrap">
    <div class="blog-heading">
      <div>
        <div class="eyebrow">{{ __('nav.blog') }}</div>
        <h2 id="blog-title">{{ $copy('home.guides') }}</h2>
      </div>
      <a class="btn btn-line" href="{{ route('blog') }}">@include('pages.button-icon', ['icon' => 'arrow']) {{ $copy('home.all_guides') }}</a>
    </div>
    @include('pages.blog-guides', ['heading' => 'h3'])
  </div>
</section>
