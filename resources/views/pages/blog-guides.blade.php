    <div class="grid g3">
        @foreach (['ruqyah', 'hijama', 'massage'] as $guide)
            <article class="scard">
                <div class="im"><img width="760" height="504" loading="lazy" src="{{ asset('images/pages/'.$guide.'.webp') }}" alt=""></div>
                <div class="bd">
                    <{{ $heading }}>{{ __('service.'.$guide) }}</{{ $heading }}>
                    <p>{{ __('meta.'.$guide) }}</p>
                    <a class="more" href="{{ route($guide) }}">{{ __('home.view_details') }} @include('pages.button-icon', ['icon' => 'arrow'])</a>
                </div>
            </article>
        @endforeach
    </div>
